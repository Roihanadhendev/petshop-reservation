<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\Supplier;
use App\Observers\ProductObserver;
use App\Services\StockReportService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Explicitly boot observer for tests since it might not boot depending on config caching in some environments
    Product::observe(ProductObserver::class);

    $this->category = Category::factory()->create();
    $this->supplier = Supplier::factory()->create();
});

it('creates an Initial Stock mutation upon product creation', function () {
    $product = Product::factory()->create([
        'category_id' => $this->category->id,
        'supplier_id' => $this->supplier->id,
        'stock' => 50
    ]);

    $mutations = StockMutation::where('product_id', $product->id)->get();
    
    expect($mutations)->toHaveCount(1)
        ->and($mutations->first()->type)->toBe('in')
        ->and($mutations->first()->quantity)->toBe(50)
        ->and($mutations->first()->description)->toBe('Initial Stock');
});

it('logs an out mutation exactly when stock is reduced', function () {
    $product = Product::factory()->create(['stock' => 50]);
    // clear initial stock mutation for pure testing of updates
    StockMutation::truncate();

    $product->withMutationContext('POS Sale', 'INV-001')->decrement('stock', 5);

    $mutation = StockMutation::first();
    
    expect($mutation)->not->toBeNull()
        ->and($mutation->product_id)->toBe($product->id)
        ->and($mutation->type)->toBe('out')
        ->and($mutation->quantity)->toBe(5)
        ->and($mutation->stock_at_time)->toBe(45)
        ->and($mutation->description)->toBe('POS Sale')
        ->and($mutation->reference)->toBe('INV-001');
});

it('logs an in mutation exactly when stock is increased', function () {
    $product = Product::factory()->create(['stock' => 10]);
    StockMutation::truncate();

    $product->withMutationContext('Manual Restock')->increment('stock', 20);

    $mutation = StockMutation::first();
    
    expect($mutation)->not->toBeNull()
        ->and($mutation->type)->toBe('in')
        ->and($mutation->quantity)->toBe(20)
        ->and($mutation->stock_at_time)->toBe(30)
        ->and($mutation->description)->toBe('Manual Restock');
});

it('does not log mutations if stock remains unchanged', function () {
    $product = Product::factory()->create(['stock' => 10, 'price' => 50000]);
    StockMutation::truncate();

    // Updating a different field
    $product->update(['price' => 55000]);

    expect(StockMutation::count())->toBe(0);
});

it('calculates weekly recap correctly across multiple movements', function () {
    // Create product in the past so its Initial Stock mutation is historical (Opening Stock)
    Carbon::setTestNow(Carbon::parse('2023-09-01 10:00:00')); // September
    $product = Product::factory()->create(['stock' => 100]);

    // Let's create historical mutations over three days in October
    Carbon::setTestNow(Carbon::parse('2023-10-02 10:00:00')); // Monday
    
    // Day 1: +50 In
    $product->withMutationContext('Manual Restock')->increment('stock', 50);

    // Day 2: -20 Out
    Carbon::setTestNow(Carbon::parse('2023-10-03 15:00:00')); // Tuesday
    $product->withMutationContext('POS Sale')->decrement('stock', 20);

    // Day 3: -10 Out
    Carbon::setTestNow(Carbon::parse('2023-10-04 12:00:00')); // Wednesday
    $product->withMutationContext('POS Sale')->decrement('stock', 10);

    // Run report from Monday to Sunday
    $service = new StockReportService();
    $report = $service->getWeeklyRecap('2023-10-02', '2023-10-08');

    expect($report)->toHaveCount(1);
    
    $data = $report->first();
    
    // Expected:
    // First mutation on Sept 1st (In 100 from Initial Stock).
    // Start interval: Oct 2nd.
    // Opening = 100 (from Sept).
    // Total In = 50 (from Day 1).
    // Total Out = 20 + 10 = 30.
    // Closing = 120
    
    expect($data['opening_stock'])->toBe(100)
        ->and($data['total_in'])->toBe(50)
        ->and($data['total_out'])->toBe(30)
        ->and($data['closing_stock'])->toBe(120)
        ->and($data['is_balanced'])->toBeTrue();
        
    // Reset time perfectly
    Carbon::setTestNow();
});
