<?php

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Services\TransactionService;

beforeEach(function (): void {
    // Create authenticated user (owner)
    $this->user = User::factory()->owner()->create();
    $this->actingAs($this->user);

    // Create supporting data
    $category = Category::factory()->create();
    $supplier = Supplier::factory()->create();

    // Create a product with known stock & price
    $this->product = Product::factory()->create([
        'category_id' => $category->id,
        'supplier_id' => $supplier->id,
        'name' => 'Royal Canin Test',
        'sku' => 'TEST-001',
        'stock' => 20,
        'price' => 100000,
        'cost_price' => 70000,
    ]);

    $this->service = new TransactionService();
});

// ─────────────────────────────────────────────────────────────
// Test 1: Member mendapat diskon 5%
// ─────────────────────────────────────────────────────────────
it('applies 5% discount for member customers', function (): void {
    $member = Customer::factory()->member()->create();

    $transaction = $this->service->createTransaction([
        'customer_id' => $member->id,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => 2],
        ],
        'payment_method' => 'cash',
    ]);

    $expectedSubtotal = 100000 * 2; // 200000
    $expectedDiscount = $expectedSubtotal * 0.05; // 10000
    $expectedFinal = $expectedSubtotal - $expectedDiscount; // 190000

    expect($transaction->total_price)->toBe(number_format($expectedSubtotal, 2, '.', ''));
    expect($transaction->discount_amount)->toBe(number_format($expectedDiscount, 2, '.', ''));
    expect($transaction->final_price)->toBe(number_format($expectedFinal, 2, '.', ''));
    expect($transaction->customer_id)->toBe($member->id);
    expect($transaction->status)->toBe('completed');
});

// ─────────────────────────────────────────────────────────────
// Test 2: Non-member diskon 0%
// ─────────────────────────────────────────────────────────────
it('applies zero discount for non-member customers', function (): void {
    $nonMember = Customer::factory()->create(['is_member' => false]);

    $transaction = $this->service->createTransaction([
        'customer_id' => $nonMember->id,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => 3],
        ],
        'payment_method' => 'transfer',
    ]);

    $expectedSubtotal = 100000 * 3; // 300000

    expect($transaction->total_price)->toBe(number_format($expectedSubtotal, 2, '.', ''));
    expect($transaction->discount_amount)->toBe('0.00');
    expect($transaction->final_price)->toBe(number_format($expectedSubtotal, 2, '.', ''));
});

// ─────────────────────────────────────────────────────────────
// Test 3: Walk-in (no customer) gets zero discount
// ─────────────────────────────────────────────────────────────
it('applies zero discount for walk-in customers (no customer selected)', function (): void {
    $transaction = $this->service->createTransaction([
        'customer_id' => null,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => 1],
        ],
        'payment_method' => 'cash',
    ]);

    expect($transaction->discount_amount)->toBe('0.00');
    expect($transaction->customer_id)->toBeNull();
});

// ─────────────────────────────────────────────────────────────
// Test 4: Stok berkurang setelah transaksi
// ─────────────────────────────────────────────────────────────
it('decrements product stock after successful transaction', function (): void {
    $initialStock = $this->product->stock; // 20
    $orderQty = 5;

    $this->service->createTransaction([
        'customer_id' => null,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => $orderQty],
        ],
        'payment_method' => 'cash',
    ]);

    $this->product->refresh();

    expect($this->product->stock)->toBe($initialStock - $orderQty); // 15
});

// ─────────────────────────────────────────────────────────────
// Test 5: Transaksi gagal jika stok kurang dari pesanan
// ─────────────────────────────────────────────────────────────
it('throws exception when order quantity exceeds available stock', function (): void {
    $this->service->createTransaction([
        'customer_id' => null,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => 999], // way more than stock of 20
        ],
        'payment_method' => 'cash',
    ]);
})->throws(Exception::class, 'Stok untuk produk Royal Canin Test tidak mencukupi.');

// ─────────────────────────────────────────────────────────────
// Test 6: Stock remains unchanged when transaction fails
// ─────────────────────────────────────────────────────────────
it('does not decrement stock when transaction fails due to insufficient stock', function (): void {
    $initialStock = $this->product->stock;

    try {
        $this->service->createTransaction([
            'customer_id' => null,
            'items' => [
                ['product_id' => $this->product->id, 'qty' => 999],
            ],
            'payment_method' => 'cash',
        ]);
    } catch (Exception) {
        // expected
    }

    $this->product->refresh();
    expect($this->product->stock)->toBe($initialStock); // unchanged
});

// ─────────────────────────────────────────────────────────────
// Test 7: Transaction details are saved correctly
// ─────────────────────────────────────────────────────────────
it('creates correct transaction details for each cart item', function (): void {
    $category = Category::factory()->create();
    $supplier = Supplier::factory()->create();

    $productB = Product::factory()->create([
        'category_id' => $category->id,
        'supplier_id' => $supplier->id,
        'name' => 'Whiskas Test',
        'sku' => 'TEST-002',
        'stock' => 50,
        'price' => 50000,
        'cost_price' => 35000,
    ]);

    $transaction = $this->service->createTransaction([
        'customer_id' => null,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => 2],
            ['product_id' => $productB->id, 'qty' => 3],
        ],
        'payment_method' => 'qris',
    ]);

    expect($transaction->details)->toHaveCount(2);

    // Detail 1: Royal Canin Test × 2
    $detail1 = $transaction->details->where('product_id', $this->product->id)->first();
    expect($detail1->qty)->toBe(2);
    expect($detail1->price)->toBe('100000.00');
    expect($detail1->subtotal)->toBe('200000.00');

    // Detail 2: Whiskas Test × 3
    $detail2 = $transaction->details->where('product_id', $productB->id)->first();
    expect($detail2->qty)->toBe(3);
    expect($detail2->price)->toBe('50000.00');
    expect($detail2->subtotal)->toBe('150000.00');

    // Total should be 200000 + 150000 = 350000
    expect($transaction->total_price)->toBe('350000.00');
    expect($transaction->payment_method)->toBe('qris');

    // Both stocks decremented
    $this->product->refresh();
    $productB->refresh();
    expect($this->product->stock)->toBe(18);
    expect($productB->stock)->toBe(47);
});

// ─────────────────────────────────────────────────────────────
// Test 8: Invoice number is generated with correct format
// ─────────────────────────────────────────────────────────────
it('generates an invoice number with correct date prefix', function (): void {
    $transaction = $this->service->createTransaction([
        'customer_id' => null,
        'items' => [
            ['product_id' => $this->product->id, 'qty' => 1],
        ],
        'payment_method' => 'cash',
    ]);

    expect($transaction->invoice_number)->toStartWith('INV-' . now()->format('Ymd') . '-');
});
