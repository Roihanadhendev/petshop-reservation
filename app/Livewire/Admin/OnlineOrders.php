<?php

namespace App\Livewire\Admin;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Online Orders - Admin')]
class OnlineOrders extends Component
{
    use WithPagination;

    public string $statusFilter = 'pending'; // 'pending', 'processing', 'completed', 'cancelled'

    public function processOrder(int $transactionId): void
    {
        $transaction = Transaction::findOrFail($transactionId);
        if ($transaction->status === 'pending') {
            $transaction->update(['status' => 'processing']);
            session()->flash('success', "Pesanan {$transaction->invoice_number} sedang diproses.");
        }
    }

    public function completeOrder(int $transactionId): void
    {
        $transaction = Transaction::findOrFail($transactionId);
        if ($transaction->status === 'processing' || $transaction->status === 'pending') {
            $transaction->update(['status' => 'completed']);
            session()->flash('success', "Pesanan {$transaction->invoice_number} selesai.");
        }
    }

    public function cancelOrder(int $transactionId): void
    {
        $transaction = Transaction::findOrFail($transactionId);
        if (in_array($transaction->status, ['pending', 'processing'])) {
            // Restore stock
            foreach ($transaction->details as $detail) {
                if ($detail->product_id) {
                    $detail->product->withMutationContext('Order Cancelled', $transaction->invoice_number)
                                    ->increment('stock', $detail->qty);
                }
            }
            $transaction->update(['status' => 'cancelled']);
            session()->flash('success', "Pesanan {$transaction->invoice_number} dibatalkan dan stok dikembalikan.");
        }
    }

    public function render(): View
    {
        $orders = Transaction::with(['customer', 'details.product'])
            ->where('order_type', 'online')
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

        // Counts for tabs
        $counts = [
            'pending' => Transaction::where('order_type', 'online')->where('status', 'pending')->count(),
            'processing' => Transaction::where('order_type', 'online')->where('status', 'processing')->count(),
            'completed' => Transaction::where('order_type', 'online')->where('status', 'completed')->count(),
            'cancelled' => Transaction::where('order_type', 'online')->where('status', 'cancelled')->count(),
        ];

        return view('livewire.admin.online-orders', [
            'orders' => $orders,
            'counts' => $counts,
        ]);
    }
}
