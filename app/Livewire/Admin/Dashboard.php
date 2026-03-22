<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Admin Dashboard')]
class Dashboard extends Component
{
    public function render(): View
    {
        $today = today()->format('Y-m-d');

        // 1. Today's Grooming Slots
        $groomingTodayCount = Reservation::where('service_type', 'grooming')
            ->whereDate('scheduled_date', $today)
            ->whereIn('status', ['confirmed', 'completed'])
            ->count();

        // 2. Hotel Occupancy
        $totalRooms = Room::count();
        $occupiedRooms = Reservation::where('service_type', 'hotel')
            ->whereIn('status', ['confirmed', 'completed', 'ongoing']) // ongoing is conceptual
            ->whereDate('check_in_at', '<=', $today)
            ->whereDate('check_out_at', '>', $today)
            ->count();

        // 3. Daily Revenue
        $dailyRevenue = Transaction::whereDate('created_at', $today)->sum('final_price');

        // 4. Low Stock Alert (stock <= min_stock)
        $lowStockProducts = Product::with(['category', 'supplier'])
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->get();

        // 5. Recent Activity Table
        $recentReservations = Reservation::with('pet')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $recentTransactions = Transaction::with('customer')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('livewire.admin.dashboard', compact(
            'groomingTodayCount',
            'totalRooms',
            'occupiedRooms',
            'dailyRevenue',
            'lowStockProducts',
            'recentReservations',
            'recentTransactions'
        ));
    }
}
