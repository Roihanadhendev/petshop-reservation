<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>{{ filled($title ?? null) ? $title.' - Petshop POS' : 'Petshop POS' }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 font-sans antialiased text-slate-600" x-data="{ sidebarOpen: false }">

    @php $role = auth()->user()->role ?? 'pelanggan'; @endphp

    {{-- Mobile Overlay for Admin/Owner --}}
    @if($role !== 'pelanggan')
    <div x-show="sidebarOpen" x-transition.opacity 
         class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden backdrop-blur-sm" 
         @click="sidebarOpen = false"></div>
    @endif

    {{-- Sidebar (Hidden on mobile for pelanggan) --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-slate-900 transition-transform duration-300 ease-in-out lg:translate-x-0 {{ $role === 'pelanggan' ? 'hidden lg:flex' : '' }}">

        {{-- Logo (Typography Driven) --}}
        <div class="flex h-20 items-center justify-between border-b border-slate-800 px-8">
            <span class="text-2xl font-black tracking-tighter text-white">PET<span class="text-primary-500">SHOP</span></span>
            @if($role !== 'pelanggan')
                <button @click="sidebarOpen = false" class="text-xs font-bold tracking-widest text-slate-400 hover:text-white uppercase lg:hidden">
                    Tutup
                </button>
            @endif
        </div>

        <nav class="flex-1 space-y-8 overflow-y-auto px-6 py-8">

            {{-- ═══ OWNER ONLY ═══ --}}
            @if($role === 'owner')
                <div>
                    <h3 class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Owner</h3>
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Dashboard
                            @if(request()->routeIs('dashboard')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                        <a href="{{ route('inventory.recap') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('inventory.recap') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Laporan Stok
                            @if(request()->routeIs('inventory.recap')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                    </div>
                </div>
            @endif

            {{-- ═══ OWNER + ADMIN ═══ --}}
            @if(in_array($role, ['owner', 'admin']))
                <div>
                    <h3 class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Kasir & Inventory</h3>
                    <div class="space-y-1">
                        <a href="{{ route('pos.index') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('pos.*') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Point of Sale
                            @if(request()->routeIs('pos.*')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                        <a href="{{ route('inventory.index') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('inventory.index', 'inventory.create', 'inventory.edit') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Produk
                            @if(request()->routeIs('inventory.index', 'inventory.create', 'inventory.edit')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                        <a href="{{ route('categories.index') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('categories.*') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Kategori
                            @if(request()->routeIs('categories.*')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Layanan</h3>
                    <div class="space-y-1">
                        <a href="{{ route('reservations.index') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('reservations.*') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Reservasi Jasa
                            @if(request()->routeIs('reservations.*')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                        <a href="{{ route('online.orders') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('online.orders') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Pesanan Online
                            @if(request()->routeIs('online.orders')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Koneksi</h3>
                    <div class="space-y-1">
                        <a href="{{ route('customers.index') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('customers.*') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Pelanggan
                            @if(request()->routeIs('customers.*')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                        <a href="{{ route('suppliers.index') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('suppliers.*') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Distributor
                            @if(request()->routeIs('suppliers.*')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                    </div>
                </div>
            @endif

            {{-- ═══ PELANGGAN ONLY (DESKTOP) ═══ --}}
            @if($role === 'pelanggan')
                <div>
                    <h3 class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Menu Portal</h3>
                    <div class="space-y-1">
                        <a href="{{ route('customer.booking') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('customer.booking') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Booking Jasa
                            @if(request()->routeIs('customer.booking')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                        <a href="{{ route('customer.order') }}" wire:navigate
                           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ request()->routeIs('customer.order') ? 'bg-primary-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Pesan Produk
                            @if(request()->routeIs('customer.order')) <span class="h-1.5 w-1.5 rounded-full bg-white"></span> @endif
                        </a>
                    </div>
                </div>
            @endif

        </nav>

        {{-- User Footer Desk --}}
        <div class="border-t border-slate-800 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-white">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-[10px] font-bold tracking-widest text-slate-500 uppercase">{{ $role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[10px] font-bold uppercase tracking-widest text-red-500 hover:text-red-400 transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="lg:pl-72 flex flex-col min-h-screen {{ $role === 'pelanggan' ? 'pb-24 lg:pb-0' : '' }}">
        {{-- Top Bar (Desktop or Admin Mobile) --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/80 px-6 backdrop-blur-md {{ $role === 'pelanggan' ? 'lg:flex hidden' : 'flex' }}">
            <div class="flex items-center gap-4">
                @if($role !== 'pelanggan')
                <button @click="sidebarOpen = true" class="text-xs font-bold uppercase tracking-widest text-slate-500 hover:text-slate-900 lg:hidden transition-colors">
                    Menu
                </button>
                @endif
                <h1 class="text-xl font-black tracking-tight text-slate-900">{{ $title ?? 'Petshop' }}</h1>
            </div>
            
            @if($role === 'pelanggan')
                <div class="text-[10px] font-bold uppercase tracking-widest text-primary-600 bg-primary-50 px-3 py-1.5 rounded-full">
                    Customer Portal
                </div>
            @endif
        </header>

        <main class="flex-1 p-4 md:p-8 relative">
            {{-- Global Loading State (Typographic) --}}
            <div wire:loading.delay class="mb-8 w-full bg-slate-900 border-l-4 border-primary-500 p-6 shadow-sm animate-pulse">
                <p class="text-xs font-black uppercase tracking-[0.3em] text-primary-400 mb-1">MEMPROSES DATA</p>
                <p class="text-sm font-bold text-slate-300 tracking-wide">MOHON TUNGGU SEBENTAR...</p>
            </div>

            {{-- Global Flash Banners --}}
            @if (session('success'))
                <div class="mb-8 w-full bg-emerald-50 border-l-4 border-emerald-500 p-6 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-900 mb-1">BERHASIL</p>
                    <p class="text-sm font-bold text-emerald-700 tracking-wide">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-8 w-full bg-red-50 border-l-4 border-red-500 p-6 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-red-900 mb-1">KESALAHAN SISTEM</p>
                    <p class="text-sm font-bold text-red-700 tracking-wide">{{ session('error') }}</p>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-8 w-full bg-amber-50 border-l-4 border-amber-500 p-6 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-900 mb-1">PERINGATAN</p>
                    <p class="text-sm font-bold text-amber-700 tracking-wide">{{ session('warning') }}</p>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    {{-- ═══ PELANGGAN BOTTOM NAV (MOBILE ONLY) ═══ --}}
    @if($role === 'pelanggan')
        <nav class="fixed inset-x-0 bottom-0 z-50 flex h-18 bg-white border-t border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.03)] lg:hidden">
            <a href="{{ route('customer.booking') }}" wire:navigate
               class="flex flex-1 flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('customer.booking') ? 'text-primary-600' : 'text-slate-400 hover:text-slate-900' }}">
                <span class="text-[10px] font-black tracking-widest uppercase">Jasa</span>
                @if(request()->routeIs('customer.booking')) <div class="h-1 w-6 rounded-full bg-primary-600"></div> @endif
            </a>
            
            <a href="{{ route('customer.order') }}" wire:navigate
               class="flex flex-1 flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('customer.order') ? 'text-primary-600' : 'text-slate-400 hover:text-slate-900' }}">
                <span class="text-[10px] font-black tracking-widest uppercase">Produk</span>
                @if(request()->routeIs('customer.order')) <div class="h-1 w-6 rounded-full bg-primary-600"></div> @endif
            </a>

            <form method="POST" action="{{ route('logout') }}" class="flex flex-1">
                @csrf
                <button type="submit" class="flex flex-1 flex-col items-center justify-center gap-1 text-slate-400 hover:text-red-500 transition-colors">
                    <span class="text-[10px] font-bold tracking-widest uppercase">Keluar</span>
                </button>
            </form>
        </nav>
    @endif

    @livewireScripts
</body>
</html>
