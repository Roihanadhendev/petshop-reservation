<?php

use App\Livewire\Admin\OnlineOrders;
use App\Livewire\Categories\CategoryList;
use App\Livewire\Customer\BookingPortal;
use App\Livewire\Customer\ProductOrder;
use App\Livewire\Customers\CustomerList;
use App\Livewire\Frontend\CompanyProfile;
use App\Livewire\Inventory\ProductForm;
use App\Livewire\Inventory\ProductList;
use App\Livewire\Inventory\WeeklyRecap;
use App\Livewire\Pos\PosTerminal;
use App\Livewire\Suppliers\SupplierList;
use Illuminate\Support\Facades\Route;

// ── Public ──────────────────────────────────────────────
Route::get('/', CompanyProfile::class)->name('home');
Route::get('/schedule', \App\Livewire\Bookings\PublicSchedule::class)->name('schedule.index');

// ── Customer (Pelanggan) ────────────────────────────────
Route::middleware(['auth', 'role:pelanggan'])->prefix('customer')->group(function (): void {
    Route::get('/booking', BookingPortal::class)->name('customer.booking');
    Route::get('/order', ProductOrder::class)->name('customer.order');
});

// ── Admin + Owner (Staff) ───────────────────────────────
Route::middleware(['auth', 'role:owner,admin'])->group(function (): void {
    Route::get('/pos', PosTerminal::class)->name('pos.index');

    Route::get('/inventory', ProductList::class)->name('inventory.index');
    Route::get('/inventory/create', ProductForm::class)->name('inventory.create');
    Route::get('/inventory/{product}/edit', ProductForm::class)->name('inventory.edit');

    Route::get('/customers', CustomerList::class)->name('customers.index');
    Route::get('/suppliers', SupplierList::class)->name('suppliers.index');
    Route::get('/categories', CategoryList::class)->name('categories.index');

    Route::get('/receipt/{transaction}', function (\App\Models\Transaction $transaction) {
        return view('receipt', ['transaction' => $transaction->load('details.product', 'customer', 'user')]);
    })->name('receipt.show');

    Route::get('/booking/grooming', \App\Livewire\Bookings\GroomingBooking::class)->name('booking.grooming');
    Route::get('/booking/hotel', \App\Livewire\Bookings\HotelBooking::class)->name('booking.hotel');
    Route::get('/reservations', \App\Livewire\Admin\ReservationList::class)->name('reservations.index');
    Route::get('/online-orders', OnlineOrders::class)->name('online.orders');
});

// ── Owner Only ──────────────────────────────────────────
Route::middleware(['auth', 'role:owner'])->group(function (): void {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/inventory/recap', WeeklyRecap::class)->name('inventory.recap');
});

require __DIR__.'/settings.php';
