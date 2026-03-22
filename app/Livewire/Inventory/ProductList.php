<?php

namespace App\Livewire\Inventory;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockOrder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Inventory - Products')]
class ProductList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $categoryFilter = '';

    public bool $showStockOrderModal = false;
    public ?int $orderProductId = null;
    public ?int $orderQuantity = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function categories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function delete(int $productId): void
    {
        Product::findOrFail($productId)->delete();
        session()->flash('success', 'Product deleted successfully.');
    }

    public function openStockOrderModal(int $productId): void
    {
        $this->orderProductId = $productId;
        $this->orderQuantity = null;
        $this->showStockOrderModal = true;
    }

    public function submitStockOrder(): void
    {
        $this->validate([
            'orderQuantity' => 'required|integer|min:1',
            'orderProductId' => 'required|exists:products,id'
        ]);

        $product = Product::with('supplier')->findOrFail($this->orderProductId);
        
        // 1. Generate WA URL
        $supplierPhone = $product->supplier->wa_number ?? '';
        $message = "Halo {$product->supplier->name}, kami dari Petshop ingin memesan produk {$product->name} (SKU: {$product->sku}) sebanyak {$this->orderQuantity} pcs. Mohon diproses.";
        $encodedMessage = urlencode($message);
        $waLink = "https://wa.me/{$supplierPhone}?text={$encodedMessage}";

        // 2. Create Stock Order
        StockOrder::create([
            'product_id' => $product->id,
            'requested_quantity' => $this->orderQuantity,
            'status' => 'pending',
            'wa_link' => $waLink
        ]);

        $this->showStockOrderModal = false;
        $this->orderProductId = null;
        $this->orderQuantity = null;

        session()->flash('success', 'Stock order recorded. Click the WhatsApp button to send your message.');
    }

    public function confirmReceipt(int $orderId): void
    {
        $order = StockOrder::findOrFail($orderId);
        
        if ($order->status !== 'pending') return;

        // Mark as completed
        $order->update(['status' => 'completed']);

        // Update Stock & trigger Observer for 'in' mutation
        $product = $order->product;
        $product->withMutationContext('Restock Received', "Order #{$order->id}")
                ->increment('stock', $order->requested_quantity);
                
        session()->flash('success', "Received {$order->requested_quantity} pcs of {$product->name}. Stock updated!");
    }

    public function render(): View
    {
        $products = Product::query()
            ->with(['category', 'supplier', 'orders' => function($query) {
                // Ensure we only eagerly load the oldest pending order so the UI can check if an item is awaiting restock
                $query->where('status', 'pending');
            }])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%");
            }))
            ->when($this->categoryFilter, fn ($q) => $q->where('category_id', $this->categoryFilter))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.inventory.product-list', compact('products'));
    }
}
