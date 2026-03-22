<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900">Pesanan Online.</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Manajemen pesanan produk dari aplikasi pelanggan.</p>
        </div>
    </div>

    {{-- Tabs --}}
    <x-ui.card class="!p-2 border-slate-200">
        <div class="flex gap-2 overflow-x-auto">
            @foreach(['pending' => 'MENUNGGU', 'processing' => 'DIPROSES', 'completed' => 'SELESAI', 'cancelled' => 'DIBATALKAN'] as $key => $label)
                <button wire:click="$set('statusFilter', '{{ $key }}')" 
                        class="whitespace-nowrap flex items-center gap-3 rounded-lg px-6 py-4 text-xs font-black tracking-widest uppercase transition-all {{ $statusFilter === $key ? 'bg-slate-900 text-white shadow-md' : 'bg-transparent text-slate-500 hover:bg-slate-50' }}">
                    {{ $label }}
                    <span class="rounded px-2 py-1 text-[10px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                        {{ $counts[$key] }} ITEM
                    </span>
                </button>
            @endforeach
        </div>
    </x-ui.card>

    {{-- Orders List --}}
    <div class="space-y-6">
        @forelse($orders as $order)
            <x-ui.card class="border-slate-200 hover:border-slate-300 transition-colors">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between mb-6 pb-6 border-b border-slate-100">
                    {{-- Order Info --}}
                    <div>
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <h3 class="text-xl font-black text-slate-900 tracking-tight">{{ $order->invoice_number }}</h3>
                            <span class="rounded px-2.5 py-1 text-[10px] font-black tracking-widest uppercase border
                                {{ $order->status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                {{ $order->status === 'processing' ? 'bg-primary-50 text-primary-700 border-primary-200' : '' }}
                                {{ $order->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-700 border-red-200' : '' }}
                            ">
                                {{ $order->status }}
                            </span>
                        </div>
                        <p class="text-xs font-bold tracking-widest text-slate-500 uppercase">PELANGGAN: <span class="text-slate-900">{{ $order->customer->name ?? 'ANONIM' }}</span> ({{ $order->customer->wa_number ?? 'TIDAK ADA KONTAK' }})</p>
                        <p class="mt-2 text-[10px] font-black tracking-[0.2em] text-slate-400">{{ $order->created_at->format('d M Y • H:i') }}</p>
                    </div>

                    {{-- Delivery & Payment Info --}}
                    <div class="lg:text-right bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <p class="text-sm font-black text-slate-900 tracking-widest border-b border-slate-200 pb-2 mb-2"> TOTAL Rp {{ number_format($order->final_price, 0, ',', '.') }}</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest flex items-center lg:justify-end gap-1 mb-1">
                            @if($order->delivery_method === 'pickup')
                                <span class="font-black text-slate-700 bg-slate-200 px-2 py-0.5 rounded mr-1">T</span> AMBIL DI TOKO
                            @else
                                <span class="font-black text-primary-700 bg-primary-100 px-2 py-0.5 rounded mr-1">D</span> DIANTAR (+ Rp {{ number_format($order->shipping_fee, 0, ',', '.') }})
                            @endif
                        </p>
                        <p class="text-[10px] font-black text-primary-600 tracking-widest uppercase">METODE PEMBAYARAN: {{ $order->payment_method }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- Items --}}
                    <div>
                        <p class="mb-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">DETAIL PRODUK</p>
                        <div class="grid gap-3">
                            @foreach($order->details as $detail)
                                <div class="flex items-center gap-4 bg-white border border-slate-100 rounded-xl p-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded bg-slate-900 font-black text-white text-xs">{{ $detail->qty }}X</span>
                                    <div>
                                        <p class="text-xs font-black text-slate-900 uppercase tracking-widest line-clamp-1">{{ $detail->product->name ?? 'PRODUK DIHAPUS' }}</p>
                                        <p class="mt-1 text-[10px] font-bold text-slate-500 tracking-widest">Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Shipping Address if Delivery & Actions --}}
                    <div class="flex flex-col justify-between">
                        @if($order->delivery_method === 'delivery' && $order->shipping_address)
                            <div class="mb-6 rounded-xl bg-slate-50 p-5 border border-slate-200">
                                <span class="block mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">ALAMAT PENGIRIMAN DETAIL:</span>
                                <p class="text-xs font-bold text-slate-700 leading-relaxed uppercase tracking-wider">{{ $order->shipping_address }}</p>
                            </div>
                        @else
                            <div class="mb-6"></div> {{-- Spacer --}}
                        @endif

                        {{-- Actions --}}
                        @if(in_array($order->status, ['pending', 'processing']))
                            <div class="flex flex-wrap items-center justify-end gap-3 pt-4">
                                @if($order->status === 'pending')
                                    <x-ui.button wire:click="processOrder({{ $order->id }})" variant="primary" class="w-full sm:w-auto">
                                        PROSES PESANAN
                                    </x-ui.button>
                                @endif
                                
                                @if(in_array($order->status, ['pending', 'processing']))
                                    <button wire:click="completeOrder({{ $order->id }})" class="w-full sm:w-auto rounded-xl bg-emerald-600 px-6 py-4 text-xs font-black tracking-widest text-white transition-all hover:bg-emerald-700">
                                        TANDAI SELESAI
                                    </button>
                                    <button wire:click="cancelOrder({{ $order->id }})" onclick="confirm('Yakin batalkan pesanan ini? Stok akan dikembalikan.') || event.stopImmediatePropagation()" class="w-full sm:w-auto rounded-xl border border-red-200 bg-red-50 px-6 py-4 text-xs font-black tracking-widest text-red-600 hover:bg-red-100 hover:border-red-300 transition-all uppercase">
                                        BATALKAN PESANAN
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </x-ui.card>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-slate-50 py-20 text-center">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-900 mb-2">TIDAK ADA PESANAN AKTIF</p>
                <p class="text-[10px] font-bold tracking-widest text-slate-500 uppercase">BELUM ADA PESANAN DENGAN STATUS '{{ $statusFilter }}'.</p>
            </div>
        @endforelse

        @if($orders->hasPages())
            <div class="mt-8">
                {{ $orders->links(data: ['scrollTo' => false]) }}
            </div>
        @endif
    </div>
</div>
