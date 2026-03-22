<?php

namespace App\Livewire\Inventory;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Product Form')]
class ProductForm extends Component
{
    public ?Product $product = null;

    public string $name = '';
    public string $sku = '';
    public int $stock = 0;
    public int $min_stock = 0;
    public string $price = '';
    public string $cost_price = '';
    public string $category_id = '';
    public string $supplier_id = '';

    public function mount(?Product $product = null): void
    {
        if ($product && $product->exists) {
            $this->product = $product;
            $this->name = $product->name;
            $this->sku = $product->sku;
            $this->stock = $product->stock;
            $this->min_stock = $product->min_stock;
            $this->price = $product->price;
            $this->cost_price = $product->cost_price;
            $this->category_id = (string) $product->category_id;
            $this->supplier_id = (string) $product->supplier_id;
        }
    }

    #[Computed]
    public function categories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    #[Computed]
    public function suppliers(): Collection
    {
        return Supplier::orderBy('name')->get();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($this->product?->id)],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:1'],
            'cost_price' => ['required', 'numeric', 'min:1'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->product && $this->product->exists) {
            $this->product->update($validated);
            session()->flash('success', 'Product updated successfully.');
        } else {
            Product::create($validated);
            session()->flash('success', 'Product created successfully.');
        }

        $this->redirect(route('inventory.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.inventory.product-form');
    }
}
