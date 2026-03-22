<?php

namespace App\Livewire\Admin;

use App\Models\Reservation;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Reservation Management')]
class ReservationList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterType = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }
    public function updatingFilterType(): void { $this->resetPage(); }

    public function updateStatus(int $reservationId, string $status): void
    {
        $reservation = Reservation::findOrFail($reservationId);
        $reservation->update(['status' => $status]);
        session()->flash('success', "Reservation status updated to {$status}.");
    }

    public function processPayment(int $reservationId): void
    {
        $reservation = Reservation::findOrFail($reservationId);
        
        // Ensure it's completed before payment
        if ($reservation->status !== 'completed') {
            $reservation->update(['status' => 'completed']);
        }

        $this->redirect(route('pos.index', [
            'reservation_id' => $reservation->id,
            'customer_id' => $reservation->customer_id,
            'service' => $reservation->service_type,
        ]), navigate: true);
    }

    public function render(): View
    {
        $reservations = Reservation::with(['customer', 'pet', 'room'])
            ->when($this->search, function ($query) {
                $query->whereHas('customer', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                      ->orWhereHas('pet', fn ($q) => $q->where('name', 'like', "%{$this->search}%"));
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterType, fn ($q) => $q->where('service_type', $this->filterType))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.admin.reservation-list', compact('reservations'));
    }
}
