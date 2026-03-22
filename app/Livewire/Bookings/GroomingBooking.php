<?php

namespace App\Livewire\Bookings;

use App\Models\Pet;
use App\Services\ReservationService;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Book Grooming')]
class GroomingBooking extends Component
{
    public string $petId = '';
    public string $scheduledDate = '';
    public string $notes = '';

    public bool $isSlotFull = false;

    // Only allow customer's own pets or any pet if admin/owner
    #[Computed]
    public function pets(): Collection
    {
        if (auth()->user()->isOwner() || auth()->user()->isAdmin()) {
            return Pet::with('customer')->orderBy('name')->get();
        }
        
        // As a fallback for customers, though currently the system assumes staff books it.
        // In a real B2C portal: \App\Models\Customer::where('user_id', auth()->id())->first()->pets
        return Pet::with('customer')->orderBy('name')->get();
    }

    public function updatedScheduledDate(string $value): void
    {
        if (empty($value)) {
            $this->isSlotFull = false;
            return;
        }

        $service = new ReservationService();
        if (!$service->hasGroomingSlot($value)) {
            $this->isSlotFull = true;
            $this->addError('scheduledDate', 'Maaf, kuota grooming untuk tanggal ini sudah penuh. (Maksimal 5 sesi per hari)');
        } else {
            $this->isSlotFull = false;
            $this->resetErrorBag('scheduledDate');
        }
    }

    public function book(): void
    {
        $this->validate([
            'petId' => ['required', 'exists:pets,id'],
            'scheduledDate' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($this->isSlotFull) {
            $this->addError('scheduledDate', 'Maaf, kuota grooming untuk tanggal ini sudah penuh.');
            return;
        }

        try {
            $service = new ReservationService();
            $service->createBooking([
                'pet_id' => $this->petId,
                'service_type' => 'grooming',
                'scheduled_date' => $this->scheduledDate,
                'notes' => $this->notes,
                'status' => 'confirmed', // Assuming staff is making the booking, or pending if customer
            ]);

            session()->flash('success', 'Berhasil membuat reservasi Grooming!');
            $this->redirect(route('schedule.index'), navigate: true);
            
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render(): View
    {
        return view('livewire.bookings.grooming-booking');
    }
}
