<?php

namespace App\Livewire\Bookings;

use App\Models\Reservation;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Public Schedule')]
class PublicSchedule extends Component
{
    public string $viewDate = '';

    public function mount()
    {
        $this->viewDate = today()->format('Y-m-d');
    }

    public function previousDay(): void
    {
        $this->viewDate = date('Y-m-d', strtotime($this->viewDate . ' -1 day'));
    }

    public function nextDay(): void
    {
        $this->viewDate = date('Y-m-d', strtotime($this->viewDate . ' +1 day'));
    }

    #[Computed]
    public function reservations(): Collection
    {
        return Reservation::with('pet')
            ->whereIn('status', ['confirmed', 'ongoing'])
            ->where(function ($query) {
                // Get grooming for the exact date OR hotel that overlaps this date
                $query->where(function ($q) {
                    $q->where('service_type', 'grooming')
                      ->whereDate('scheduled_date', $this->viewDate);
                })->orWhere(function ($q) {
                    $q->where('service_type', 'hotel')
                      ->whereDate('check_in_at', '<=', $this->viewDate)
                      ->whereDate('check_out_at', '>', $this->viewDate);
                });
            })
            ->orderBy('service_type')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.bookings.public-schedule');
    }
}
