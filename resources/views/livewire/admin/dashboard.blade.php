<div>
    <x-slot name="title">Command Center</x-slot>

    <div class="mb-8">
        <h2 class="text-3xl font-black tracking-tight text-slate-900">Command Center.</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">Pemantauan aktivitas harian toko, pendapatan, dan peringatan inventaris.</p>
    </div>

    {{-- Summary Widgets Grid --}}
    <div class="mb-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        
        {{-- Widget: Today's Grooming (Blue) --}}
        <x-ui.card class="!p-6 border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">JADWAL GROOMING HARI INI</p>
                <span class="text-[10px] font-black uppercase tracking-widest text-primary-600 bg-primary-50 px-2 py-1 rounded">AKTIF</span>
            </div>
            <div>
                <div class="flex items-baseline gap-2">
                    <p class="text-5xl font-black text-slate-900 tracking-tighter">{{ $groomingTodayCount }}</p>
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">/ 5 SLOT</span>
                </div>
                <div class="mt-4 w-full bg-slate-100 h-2">
                    <div class="bg-primary-500 h-2" style="width: {{ ($groomingTodayCount / 5) * 100 }}%"></div>
                </div>
            </div>
        </x-ui.card>

        {{-- Widget: Hotel Occupancy (Purple) --}}
        <x-ui.card class="!p-6 border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">AKUPANSI HOTEL</p>
                <span class="text-[10px] font-black uppercase tracking-widest text-primary-600 bg-primary-50 px-2 py-1 rounded">TERISI</span>
            </div>
            <div>
                <div class="flex items-baseline gap-2">
                    <p class="text-5xl font-black text-slate-900 tracking-tighter">{{ $occupiedRooms }}</p>
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">/ {{ $totalRooms }} KAMAR</span>
                </div>
                <div class="mt-4 w-full bg-slate-100 h-2">
                    <div class="bg-primary-500 h-2" style="width: {{ $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0 }}%"></div>
                </div>
            </div>
        </x-ui.card>

        {{-- Widget: Daily Revenue (Green) --}}
        <x-ui.card class="!p-6 border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PENDAPATAN HARIAN</p>
                <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600 bg-emerald-50 px-2 py-1 rounded border border-emerald-100">PROFIT</span>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900 tracking-tight mt-2">Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</p>
                <p class="mt-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">TUTUP BUKU UNTUK TANGGAL: {{ date('d M Y') }}</p>
            </div>
        </x-ui.card>

    </div>

    {{-- Secondary Grid: Activity and Alerts --}}
    <div class="grid gap-8 lg:grid-cols-2">
        
        {{-- Transactions & Reservations Panel --}}
        <div class="space-y-8">
            {{-- Recent Transactions --}}
            <x-ui.card class="!p-0 border-slate-200">
                <div class="border-b border-slate-200 px-6 py-5 bg-slate-50">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-900">TRANSAKSI POS TERAKHIR</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentTransactions as $tx)
                        <div class="flex items-center justify-between p-5 px-6 hover:bg-slate-50 transition-colors group">
                            <div>
                                <p class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors">{{ $tx->invoice_number }}</p>
                                <p class="text-[10px] font-bold tracking-widest text-slate-400 mt-1 uppercase">{{ $tx->customer->name ?? 'WALK-IN CUSTOMER' }} • {{ $tx->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-black text-emerald-600">+ Rp {{ number_format($tx->final_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA TRANSAKSI HARI INI</p>
                        </div>
                    @endforelse
                </div>
            </x-ui.card>

            {{-- Recent Reservations --}}
            <x-ui.card class="!p-0 border-slate-200">
                <div class="border-b border-slate-200 px-6 py-5 bg-slate-50">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-900">RESERVASI TERBARU</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentReservations as $res)
                        <div class="flex items-center justify-between p-5 px-6 hover:bg-slate-50 transition-colors group">
                            <div class="flex items-center gap-4">
                                <div class="hidden sm:flex h-10 w-10 items-center justify-center rounded bg-slate-100 border border-slate-200">
                                    <span class="text-xs font-black uppercase tracking-widest text-slate-500">{{ substr($res->service_type, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors uppercase">{{ $res->pet->name }} <span class="text-[10px] font-bold text-slate-400 tracking-widest ml-1">[{{ $res->service_type }}]</span></p>
                                    <p class="text-[10px] font-bold tracking-widest text-slate-400 mt-1 uppercase">{{ $res->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div>
                                <span class="inline-flex py-1 px-3 rounded border text-[10px] font-black uppercase tracking-[0.2em] {{ $res->status === 'completed' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($res->status === 'confirmed' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-slate-200 bg-slate-100 text-slate-700') }}">
                                    {{ $res->status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA RESERVASI TERBARU</p>
                        </div>
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        {{-- Low Stock Alerts Panel (Red) --}}
        <div class="flex h-full flex-col overflow-hidden">
            <x-ui.card class="!p-0 h-full flex flex-col border border-red-200">
                <div class="border-b border-red-100 bg-red-50 px-6 py-5">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] text-red-900">PERINGATAN STOK TIPIS DARURAT</h3>
                    <p class="mt-2 text-[10px] font-bold tracking-widest text-red-700 uppercase">PRODUK YANG MEMBUTUHKAN RESTOCK SEGERA.</p>
                </div>
                <div class="flex-1 divide-y divide-slate-100 overflow-y-auto bg-white">
                    @forelse($lowStockProducts as $product)
                        <div class="flex items-center justify-between p-5 px-6 hover:bg-red-50/30 transition-colors">
                            <div class="min-w-0 flex-1 pr-4">
                                <p class="truncate text-sm font-black text-slate-900 uppercase">{{ $product->name }}</p>
                                <p class="truncate text-[10px] font-bold tracking-widest text-slate-400 mt-1 uppercase">SKU: {{ $product->sku }} | DISTRIBUTOR: {{ $product->supplier->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-black {{ $product->stock === 0 ? 'text-red-600' : 'text-orange-500' }}">{{ $product->stock }}</p>
                                <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500 mt-1">Batas Minimal: {{ $product->min_stock }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="flex h-full flex-col items-center justify-center p-12 text-center bg-emerald-50/30">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-800">STATUS INVENTARIS AMAN</p>
                            <p class="mt-2 text-[10px] font-bold tracking-widest text-emerald-600/70 uppercase">TIDAK ADA PRODUK DI BAWAH BATAS MINIMAL STOK.</p>
                        </div>
                    @endforelse
                </div>
                
                @if($lowStockProducts->count() > 0)
                    <div class="border-t border-red-100 bg-red-50 p-4">
                        <a href="{{ route('inventory.index') }}" wire:navigate class="block w-full text-center bg-red-600 hover:bg-red-700 text-white py-4 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] transition-colors">
                            KELOLA INVENTARIS SEKARANG
                        </a>
                    </div>
                @endif
            </x-ui.card>
        </div>

    </div>
</div>
