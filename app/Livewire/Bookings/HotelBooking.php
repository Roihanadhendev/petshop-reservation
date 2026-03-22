<?php

namespace App\Livewire\Bookings;

use App\Models\Pet;
use App\Models\Room;
use App\Services\ReservationService;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Book Hotel')]
class HotelBooking extends Component
{
    public string $petId = '';
    public string $checkIn = '';
    public string $checkOut = '';
    public string $roomId = '';
    public string $notes = '';

    public array $availableRooms = [];

    #[Computed]
    public function pets(): Collection
    {
        return Pet::with('customer')->orderBy('name')->get();
    }

    public function updatedCheckIn(): void
    {
        $this->checkAvailability();
    }

    public function updatedCheckOut(): void
    {
        $this->checkAvailability();
    }

    public function checkAvailability(): void
    {
        $this->availableRooms = [];
        $this->roomId = '';

        if (empty($this->checkIn) || empty($this->checkOut)) {
            return;
        }

        if (strtotime($this->checkIn) >= strtotime($this->checkOut)) {
            $this->addError('checkOut', 'Tanggal Check-out harus setelah Check-in.');
            return;
        }

        $this->resetErrorBag('checkOut');

        $service = new ReservationService();
        $allRooms = Room::where('is_available', true)->get();

        foreach ($allRooms as $room) {
            if ($service->isRoomAvailable($room->id, $this->checkIn, $this->checkOut)) {
                $this->availableRooms[] = [
                    'id' => $room->id,
                    'room_number' => $room->room_number,
                    'type' => $room->type,
                    'price' => $room->price_per_night,
                ];
            }
        }
        
        if (empty($this->availableRooms)) {
            session()->flash('warning', 'Tidak ada kamar tersedia pada rentang tanggal tersebut.');
        }
    }

    public function book(): void
    {
        $this->validate([
            'petId' => ['required', 'exists:pets,id'],
            'checkIn' => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'roomId' => ['required', 'exists:rooms,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $service = new ReservationService();
            $service->createBooking([
                'pet_id' => $this->petId,
                'room_id' => $this->roomId,
                'service_type' => 'hotel',
                'check_in_at' => $this->checkIn,
                'check_out_at' => $this->checkOut,
                'notes' => $this->notes,
                'status' => 'confirmed',
            ]);

            session()->flash('success', 'Berhasil membuat reservasi Hotel!');
            $this->redirect(route('schedule.index'), navigate: true);
            
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render(): View
    {
        return view('livewire.bookings.hotel-booking');
    }
}
