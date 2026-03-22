<?php

namespace App\Livewire\Inventory;

use App\Services\StockReportService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Weekly Stock Recap')]
class WeeklyRecap extends Component
{
    public string $weekRange = ''; // Format: YYYY-MM-DD to YYYY-MM-DD
    public string $startDate = '';
    public string $endDate = '';

    public function mount(): void
    {
        // ── IDOR Prevention: Double-check beyond middleware ──
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang boleh mengakses laporan stok.');
        }

        // Default to current week (Monday to Sunday)
        $this->startDate = Carbon::now()->startOfWeek()->format('Y-m-d');
        $this->endDate = Carbon::now()->endOfWeek()->format('Y-m-d');
        $this->weekRange = $this->startDate . ' to ' . $this->endDate;
    }

    public function updatedWeekRange($value): void
    {
        // Handle Flatpickr range input (e.g. "2023-10-01 to 2023-10-07")
        $parts = explode(' to ', $value);
        if (count($parts) === 2) {
            $this->startDate = trim($parts[0]);
            $this->endDate = trim($parts[1]);
        } elseif (count($parts) === 1 && !empty($parts[0])) {
            // Selecting a single day essentially makes it start = end
            $this->startDate = trim($parts[0]);
            $this->endDate = trim($parts[0]);
        }
    }

    public function render(StockReportService $reportService): View
    {
        $reportData = collect();

        if ($this->startDate && $this->endDate) {
            $reportData = $reportService->getWeeklyRecap($this->startDate, $this->endDate);
        }

        return view('livewire.inventory.weekly-recap', [
            'reportData' => $reportData,
        ]);
    }
}
