<?php

namespace App\Livewire\Pos;

use App\Models\Customer;
use App\Models\Product;
use App\Services\DiscountService;
use App\Services\TransactionService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Point of Sale')]
class PosTerminal extends Component
{
    public string $search = '';
    public string $customerId = '';
    public string $paymentMethod = 'cash';

    /** @var array<int, array{product_id: int, name: string, sku: string, price: float, qty: int, max_stock: int}> */
    public array $cart = [];

    public ?int $lastTransactionId = null;
    
    #[Url]
    public ?int $reservation_id = null;
    
    #[Url]
    public ?int $customer_id = null;

    public function mount(): void
    {
        $this->reservation_id = request()->query('reservation_id', $this->reservation_id);
        $this->customer_id = request()->query('customer_id', $this->customer_id);

        // Auto-fill customer from query string (from Reservation Proses Nota)
        if ($this->customer_id && !$this->customerId) {
            $this->customerId = (string) $this->customer_id;
        }

        if ($this->reservation_id) {
            $reservation = \App\Models\Reservation::with(['pet', 'room', 'customer'])->find($this->reservation_id);
            if ($reservation && $reservation->status === 'completed') {
                // Auto-fill customer from reservation if not already set
                if (!$this->customerId) {
                    $this->customerId = (string) $reservation->customer_id;
                }

                $price = 0;
                $serviceName = '';

                if ($reservation->service_type === 'grooming') {
                    $price = 150000; // Flat fee for grooming
                    $serviceName = "Grooming - {$reservation->pet->name}";
                } elseif ($reservation->service_type === 'hotel') {
                    $days = \Carbon\Carbon::parse($reservation->check_in_at)->diffInDays(\Carbon\Carbon::parse($reservation->check_out_at));
                    if ($days == 0) $days = 1;
                    $price = $reservation->room->price_per_night * $days;
                    $serviceName = "Hotel ({$days} malam) - {$reservation->pet->name}";
                }

                $this->cart[] = [
                    'product_id' => 999999,
                    'name' => $serviceName,
                    'sku' => strtoupper($reservation->service_type),
                    'price' => (float) $price,
                    'qty' => 1,
                    'max_stock' => 999,
                ];
            }
        }
    }

    #[Computed]
    public function searchResults(): Collection
    {
        if (strlen($this->search) < 2) {
            return new Collection();
        }

        return Product::where('stock', '>', 0)
            ->where(function ($q): void {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%");
            })
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function customers(): Collection
    {
        return Customer::orderBy('name')->get();
    }

    #[Computed]
    public function selectedCustomer(): ?Customer
    {
        return $this->customerId ? Customer::find($this->customerId) : null;
    }

    #[Computed]
    public function subtotal(): float
    {
        return collect($this->cart)->sum(fn (array $item): float => $item['price'] * $item['qty']);
    }

    #[Computed]
    public function discountAmount(): float
    {
        $discountService = app(DiscountService::class);

        return $discountService->calculateDiscount($this->subtotal, $this->selectedCustomer);
    }

    #[Computed]
    public function finalTotal(): float
    {
        return $this->subtotal - $this->discountAmount;
    }

    public function addToCart(int $productId): void
    {
        $product = Product::findOrFail($productId);

        $existingIndex = $this->findCartIndex($productId);

        if ($existingIndex !== null) {
            $currentQty = $this->cart[$existingIndex]['qty'];
            if ($currentQty + 1 > $product->stock) {
                session()->flash('error', "Cannot add more. Stock available: {$product->stock}");

                return;
            }
            $this->cart[$existingIndex]['qty']++;
        } else {
            if ($product->stock < 1) {
                session()->flash('error', 'Product is out of stock.');

                return;
            }
            $this->cart[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->price,
                'qty' => 1,
                'max_stock' => $product->stock,
            ];
        }

        $this->search = '';
    }

    public function updateQty(int $index, int $qty): void
    {
        if (! isset($this->cart[$index])) {
            return;
        }

        $product = Product::find($this->cart[$index]['product_id']);
        if (! $product) {
            return;
        }

        if ($qty < 1) {
            $this->removeFromCart($index);

            return;
        }

        if ($qty > $product->stock) {
            session()->flash('error', "Max stock available: {$product->stock}");
            $this->cart[$index]['qty'] = $product->stock;

            return;
        }

        $this->cart[$index]['qty'] = $qty;
    }

    public function removeFromCart(int $index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function checkout(): void
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Cart is empty.');

            return;
        }

        try {
            $transactionService = new TransactionService();
            $transaction = $transactionService->createTransaction([
                'customer_id' => $this->customerId ? (int) $this->customerId : null,
                'items' => collect($this->cart)->map(fn (array $item): array => [
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'] ?? 0,
                ])->all(),
                'payment_method' => $this->paymentMethod,
            ]);

            $this->lastTransactionId = $transaction->id;
            $this->cart = [];
            $this->customerId = '';
            $this->search = '';
            $this->paymentMethod = 'cash';

            session()->flash('success', "Transaction completed! Invoice: {$transaction->invoice_number}");
        } catch (\Exception $e) {
            session()->flash('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    private function findCartIndex(int $productId): ?int
    {
        foreach ($this->cart as $index => $item) {
            if ($item['product_id'] === $productId) {
                return $index;
            }
        }

        return null;
    }

    public function render(): View
    {
        return view('livewire.pos.pos-terminal');
    }
}
