<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionService
{
    /**
     * Memproses transaksi penjualan, perhitungan diskon, dan update stok.
     *
     * @param  array{customer_id?: int|null, items: array<int, array{product_id: int, qty: int}>, payment_method: string}  $data
     *
     * @throws Exception
     */
    public function createTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data): Transaction {
            $customer = Customer::find($data['customer_id'] ?? null);
            $subtotal = 0;
            $items = $data['items'];

            // 1. Validasi Stok & Hitung Subtotal (with pessimistic locking)
            foreach ($items as $item) {
                if ($item['product_id'] == 999999) {
                    $subtotal += $item['price'] * $item['qty'];
                    continue;
                }

                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new Exception("Stok untuk produk {$product->name} tidak mencukupi.");
                }

                $subtotal += $product->price * $item['qty'];
                $item['price'] = $product->price; // standardize price matching db
            }


            // 2. Logika Diskon Member (5%)
            $discountService = new DiscountService();
            $discountAmount = $discountService->calculateDiscount($subtotal, $customer);

            $finalPrice = $subtotal - $discountAmount;

            // 3. Generate Invoice Number (e.g. INV-20260315-A1B2)
            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            // 4. Simpan Header Transaksi
            $transaction = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => auth()->id(),
                'customer_id' => $customer->id ?? null,
                'total_price' => $subtotal,
                'discount_amount' => $discountAmount,
                'final_price' => $finalPrice,
                'payment_method' => $data['payment_method'],
                'status' => 'completed',
            ]);

            // 5. Simpan Detail & Update Stok
            foreach ($items as $item) {
                if ($item['product_id'] == 999999) {
                    $transaction->details()->create([
                        'product_id' => null, // null for generic service
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'subtotal' => $item['price'] * $item['qty'],
                    ]);
                    continue;
                }

                $product = Product::find($item['product_id']);
                $transaction->details()->create([
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['qty'],
                ]);

                // Decrement Stok with Context so Observer logs it as POS Sale
                $product->withMutationContext('POS Transaction', $transaction->invoice_number)
                        ->decrement('stock', $item['qty']);
            }

            return $transaction->load('details.product', 'customer', 'user');
        });
    }
}
