<?php

namespace App\Livewire\Customer;

use App\Models\Customer;
use App\Models\Pet;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Booking')]
class BookingPortal extends Component
{
    // Service selection
    public string $serviceType = 'grooming';

    // Grooming fields
    public string $groomingDate = '';
    public int $groomingSlotsLeft = 5;

    // Hotel fields
    public string $checkInDate = '';
    public string $checkOutDate = '';
    public string $selectedRoomId = '';

    // Common
    public string $petName = '';
    public string $petSpecies = 'dog';
    public string $notes = '';

    // UI state
    public bool $showSuccess = false;
    public string $successMessage = '';

    public function mount(): void
    {
        if (auth()->user()->role !== 'pelanggan') {
            abort(403, 'Halaman ini hanya untuk pelanggan.');
        }
    }

    public function updatedGroomingDate(string $value): void
    {
        if (empty($value)) return;

        $booked = Reservation::where('service_type', 'grooming')
            ->where('scheduled_date', $value)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $this->groomingSlotsLeft = max(0, 5 - $booked);
    }

    public function getAvailableRoomsProperty(): Collection
    {
        if (empty($this->checkInDate) || empty($this->checkOutDate)) {
            return collect();
        }

        return Room::where('is_available', true)
            ->whereDoesntHave('reservations', function ($query) {
                $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('check_in_at', '<', $this->checkOutDate)
                    ->where('check_out_at', '>', $this->checkInDate);
            })
            ->get();
    }

    public function getMyReservationsProperty(): Collection
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Find the customer record linked to this user's email/name
        $customer = Customer::where('wa_number', $user->email)
            ->orWhere('name', $user->name)
            ->first();

        if (!$customer) {
            return collect();
        }

        return Reservation::with(['pet', 'room'])
            ->where('customer_id', $customer->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    public function submitBooking(): void
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Find or create a customer record for this user
        $customer = Customer::firstOrCreate(
            ['name' => $user->name],
            ['wa_number' => $user->email, 'is_member' => false]
        );

        // Create or find the pet
        $pet = Pet::firstOrCreate(
            ['customer_id' => $customer->id, 'name' => $this->petName],
            ['species' => $this->petSpecies]
        );

        $reservationService = app(ReservationService::class);

        $data = [
            'customer_id' => $customer->id,
            'pet_id' => $pet->id,
            'service_type' => $this->serviceType,
            'notes' => $this->notes,
        ];

        if ($this->serviceType === 'grooming') {
            $this->validate([
                'groomingDate' => 'required|date|after_or_equal:today',
                'petName' => 'required|string|min:2',
            ]);

            if (!$reservationService->hasGroomingSlot($this->groomingDate)) {
                session()->flash('error', 'Maaf, slot grooming pada tanggal tersebut sudah penuh (maks 5/hari).');
                return;
            }

            $data['scheduled_date'] = $this->groomingDate;
        } else {
            $this->validate([
                'checkInDate' => 'required|date|after_or_equal:today',
                'checkOutDate' => 'required|date|after:checkInDate',
                'selectedRoomId' => 'required|exists:rooms,id',
                'petName' => 'required|string|min:2',
            ]);

            $room = Room::findOrFail($this->selectedRoomId);
            if (!$reservationService->isRoomAvailable((int) $room->id, $this->checkInDate, $this->checkOutDate)) {
                session()->flash('error', 'Maaf, kamar tersebut tidak tersedia pada tanggal yang dipilih.');
                return;
            }

            $data['room_id'] = $room->id;
            $data['check_in_at'] = $this->checkInDate;
            $data['check_out_at'] = $this->checkOutDate;
        }

        try {
            $reservationService->createBooking($data);
            $this->showSuccess = true;
            $this->successMessage = 'Reservasi berhasil dibuat! Status: Pending.';
            $this->reset(['petName', 'petSpecies', 'notes', 'groomingDate', 'checkInDate', 'checkOutDate', 'selectedRoomId']);
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membuat reservasi: ' . $e->getMessage());
        }
    }

    public function render(): View
    {
        return view('livewire.customer.booking-portal');
    }
}
