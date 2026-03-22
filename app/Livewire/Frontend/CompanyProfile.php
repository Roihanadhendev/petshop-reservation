<?php

namespace App\Livewire\Frontend;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Petshop - Pet Care & Grooming')]
class CompanyProfile extends Component
{
    public int $groomingSlotsToday = 0;
    public int $maxGroomingSlots = 5;

    public function mount(): void
    {
        $this->groomingSlotsToday = Reservation::where('service_type', 'grooming')
            ->where('scheduled_date', Carbon::today()->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();
    }

    public function render(): View
    {
        return view('livewire.frontend.company-profile');
    }
}
