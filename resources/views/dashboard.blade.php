<x-layouts::app.sidebar :title="'Dashboard'">
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
            <p class="mt-1 text-sm text-gray-500">Welcome back, {{ auth()->user()->name }}!</p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $totalProducts = \App\Models\Product::count();
                $lowStockCount = \App\Models\Product::whereColumn('stock', '<=', 'min_stock')->count();
                $todayTransactions = \App\Models\Transaction::whereDate('created_at', today())->count();
                $todayRevenue = \App\Models\Transaction::whereDate('created_at', today())->sum('final_price');
            @endphp

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-indigo-100 p-2.5">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
                        <p class="text-xs text-gray-500">Total Products</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-red-100 p-2.5">
                        <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $lowStockCount }}</p>
                        <p class="text-xs text-gray-500">Low Stock Items</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-emerald-100 p-2.5">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $todayTransactions }}</p>
                        <p class="text-xs text-gray-500">Today's Sales</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-amber-100 p-2.5">
                        <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500">Today's Revenue</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Quick Actions</h3>
            <div class="grid gap-3 sm:grid-cols-3">
                <a href="{{ route('pos.index') }}" wire:navigate class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-all hover:border-indigo-300 hover:bg-indigo-50">
                    <div class="rounded-lg bg-indigo-100 p-2"><svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Open POS</p>
                        <p class="text-xs text-gray-500">Start a new sale</p>
                    </div>
                </a>
                <a href="{{ route('inventory.create') }}" wire:navigate class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-all hover:border-emerald-300 hover:bg-emerald-50">
                    <div class="rounded-lg bg-emerald-100 p-2"><svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Add Product</p>
                        <p class="text-xs text-gray-500">Add to inventory</p>
                    </div>
                </a>
                <a href="{{ route('customers.index') }}" wire:navigate class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-all hover:border-amber-300 hover:bg-amber-50">
                    <div class="rounded-lg bg-amber-100 p-2"><svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Customers</p>
                        <p class="text-xs text-gray-500">Manage customers</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-layouts::app.sidebar>
