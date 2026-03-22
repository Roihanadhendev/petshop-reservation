<?php

namespace App\Livewire\Customer;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pesan Produk - Petshop')]
class ProductOrder extends Component
{
    public string $search = '';
    public int $categoryId = 0;
    
    // Cart structure: [product_id => ['name' => string, 'price' => float, 'qty' => int, 'max_stock' => int]]
    public array $cart = [];
    
    // Checkout Fields
    public string $deliveryMethod = 'pickup'; // 'pickup' or 'delivery'
    public string $shippingAddress = '';
    public int $shippingFee = 15000;
    public string $paymentMethod = 'cash'; // 'cash', 'transfer', 'qris'
    
    // UI state
    public bool $showCheckout = false;
    public bool $showSuccess = false;
    public ?string $successInvoice = null;

    public function addToCart(int $productId): void
    {
        $product = Product::find($productId);
        if (!$product || $product->stock <= 0) return;

        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['qty'] < $product->stock) {
                $this->cart[$productId]['qty']++;
            } else {
                session()->flash('error', "Stok {$product->name} tersisa {$product->stock}.");
            }
        } else {
            $this->cart[$productId] = [
                'name' => $product->name,
                'price' => (float) $product->price,
                'qty' => 1,
                'max_stock' => $product->stock,
            ];
        }
    }

    public function increaseQty(int $productId): void
    {
        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['qty'] < $this->cart[$productId]['max_stock']) {
                $this->cart[$productId]['qty']++;
            } else {
                session()->flash('error', "Stok maksimal tercapai.");
            }
        }
    }

    public function decreaseQty(int $productId): void
    {
        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['qty'] > 1) {
                $this->cart[$productId]['qty']--;
            } else {
                unset($this->cart[$productId]);
            }
        }
    }

    public function removeItem(int $productId): void
    {
        unset($this->cart[$productId]);
    }

    public function toggleCheckout(): void
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang masih kosong.');
            return;
        }
        $this->showCheckout = !$this->showCheckout;
    }

    public function submitOrder(): void
    {
        $this->validate([
            'deliveryMethod' => 'required|in:pickup,delivery',
            'shippingAddress' => 'required_if:deliveryMethod,delivery',
            'paymentMethod' => 'required|in:cash,transfer,qris',
        ]);

        if (empty($this->cart)) return;

        $user = auth()->user();
        $customer = $user->customer;

        if (!$customer) {
            // Auto-create for backward compatibility (older accounts)
            $customer = $user->customer()->create([
                'name' => $user->name,
                'wa_number' => '-',
                'is_member' => true,
            ]);
        }

        try {
            DB::transaction(function () use ($user, $customer) {
                $subtotal = collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
                
                // Discount 5% fixed for members (auto true for registered pelanggan)
                $discountAmount = $customer->is_member ? ($subtotal * 0.05) : 0;
                
                $fee = $this->deliveryMethod === 'delivery' ? $this->shippingFee : 0;
                $finalPrice = ($subtotal - $discountAmount) + $fee;

                $invoiceNumber = 'ONL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

                // Re-verify stock with lockForUpdate to prevent race conditions
                foreach ($this->cart as $id => $item) {
                    $product = Product::lockForUpdate()->findOrFail($id);
                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi.");
                    }
                }

                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => $user->id,
                    'customer_id' => $customer->id,
                    'order_type' => 'online',
                    'total_price' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'final_price' => $finalPrice,
                    'payment_method' => $this->paymentMethod,
                    'delivery_method' => $this->deliveryMethod,
                    'shipping_fee' => $fee,
                    'shipping_address' => $this->deliveryMethod === 'delivery' ? $this->shippingAddress : null,
                    'status' => 'pending', // Requires admin approval
                ]);

                foreach ($this->cart as $id => $item) {
                    $product = Product::find($id);
                    $transaction->details()->create([
                        'product_id' => $id,
                        'qty' => $item['qty'],
                        'price' => $product->price,
                        'subtotal' => $product->price * $item['qty'],
                    ]);

                    // Deduct stock immediately
                    $product->withMutationContext('Online Order', $invoiceNumber)
                            ->decrement('stock', $item['qty']);
                }

                $this->successInvoice = $invoiceNumber;
            });

            $this->cart = [];
            $this->showCheckout = false;
            $this->showSuccess = true;

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render(): View
    {
        $products = collect();
        if (!$this->showCheckout && !$this->showSuccess) {
            $query = Product::with('category')->where('stock', '>', 0);
            
            if ($this->search) {
                $query->where('name', 'like', "%{$this->search}%");
            }
            if ($this->categoryId > 0) {
                $query->where('category_id', $this->categoryId);
            }
            
            $products = $query->latest()->limit(20)->get();
        }

        $categories = \App\Models\Category::all();

        // Calculate Cart Totals
        $subtotal = collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
        $discount = auth()->user()->customer?->is_member ? ($subtotal * 0.05) : 0;
        $fee = $this->deliveryMethod === 'delivery' ? $this->shippingFee : 0;
        $grandTotal = ($subtotal - $discount) + $fee;

        return view('livewire.customer.product-order', [
            'products' => $products,
            'categories' => $categories,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'fee' => $fee,
            'grandTotal' => $grandTotal,
        ]);
    }
}
