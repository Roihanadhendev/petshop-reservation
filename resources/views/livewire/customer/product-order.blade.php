<div class="mx-auto max-w-5xl space-y-8">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900">Katalog Produk.</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Kebutuhan nutrisi dan perlengkapan harian premium untuk hewan peliharaan Anda.</p>
        </div>
        @if(auth()->user()->customer?->is_member)
            <div class="inline-flex items-center rounded-full border border-primary-200 bg-primary-50 px-5 py-2">
                <span class="text-[10px] font-black uppercase tracking-widest text-primary-700">MEMBER VIP — DISKON 5% AKTIF</span>
            </div>
        @endif
    </div>

    {{-- Success State --}}
    @if($showSuccess)
        <x-ui.card class="text-center py-16">
            <h2 class="text-xs font-black uppercase tracking-[0.2em] text-emerald-600 mb-4">TRANSAKSI BERHASIL</h2>
            <h1 class="text-4xl font-black tracking-tight text-slate-900 mb-2">Pesanan Diterima.</h1>
            <p class="text-lg text-slate-500 max-w-md mx-auto">Sistem kami sedang memproses pesanan Anda. Terima kasih telah mempercayakan kebutuhan hewan Anda kepada kami.</p>
            
            <div class="mt-10 mx-auto max-w-sm rounded-xl border border-slate-100 bg-slate-50 p-6">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">KODE INVOICE REFERENSI</p>
                <p class="text-2xl font-black tracking-widest text-primary-600">{{ $successInvoice }}</p>
            </div>
            
            <div class="mt-12">
                <x-ui.button wire:click="$set('showSuccess', false)" variant="primary">KEMBALI KE KATALOG</x-ui.button>
            </div>
        </x-ui.card>

    {{-- Checkout Form --}}
    @elseif($showCheckout)
        <div class="grid gap-8 md:grid-cols-3">
            {{-- Left: Checkout Form --}}
            <div class="md:col-span-2 space-y-6">
                
                {{-- Delivery Details --}}
                <x-ui.card>
                    <h3 class="mb-6 text-sm font-black uppercase tracking-widest text-slate-900">1. METODE PENGIRIMAN</h3>
                    
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="flex cursor-pointer flex-col gap-2 rounded-xl border-2 p-5 transition-all text-left {{ $deliveryMethod === 'pickup' ? 'border-primary-500 bg-primary-50' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                            <input type="radio" wire:model.live="deliveryMethod" value="pickup" class="sr-only">
                            <span class="text-[10px] font-black uppercase tracking-widest {{ $deliveryMethod === 'pickup' ? 'text-primary-600' : 'text-slate-400' }}">AMBIL DI TOKO</span>
                            <span class="text-lg font-bold text-slate-900">Bebas Biaya</span>
                        </label>
                        <label class="flex cursor-pointer flex-col gap-2 rounded-xl border-2 p-5 transition-all text-left {{ $deliveryMethod === 'delivery' ? 'border-primary-500 bg-primary-50' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                            <input type="radio" wire:model.live="deliveryMethod" value="delivery" class="sr-only">
                            <span class="text-[10px] font-black uppercase tracking-widest {{ $deliveryMethod === 'delivery' ? 'text-primary-600' : 'text-slate-400' }}">DELIVERY KURIR</span>
                            <span class="text-lg font-bold text-slate-900">+ RP {{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </label>
                    </div>

                    @if($deliveryMethod === 'delivery')
                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <x-ui.label>ALAMAT PENGIRIMAN LENGKAP</x-ui.label>
                            <textarea wire:model="shippingAddress" rows="3" placeholder="Nama Jalan, RT/RW, Patokan Spesifik..."
                                      class="w-full rounded-xl border border-slate-300 bg-white p-4 text-sm font-medium text-slate-900 transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20"></textarea>
                            @error('shippingAddress') <span class="mt-2 block text-xs font-bold text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </x-ui.card>

                {{-- Payment Method --}}
                <x-ui.card>
                    <h3 class="mb-6 text-sm font-black uppercase tracking-widest text-slate-900">2. METODE PEMBAYARAN</h3>
                    <select wire:model="paymentMethod" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-4 text-sm font-bold text-slate-900 transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none">
                        <option value="cash">{{ $deliveryMethod === 'delivery' ? 'CASH ON DELIVERY (BAYAR DI TEMPAT)' : 'CASH / PEMBAYARAN DI KASIR' }}</option>
                        <option value="transfer">TRANSFER BANK MANUAL (VERIFIKASI ADMIN)</option>
                        <option value="qris">QRIS DIGITAL (AKTIF SAAT PENGAMBILAN)</option>
                    </select>
                </x-ui.card>
                
                {{-- Action Buttons --}}
                <div class="flex flex-col-reverse sm:flex-row items-center gap-4 pt-4">
                    <x-ui.button wire:click="toggleCheckout" variant="secondary" class="w-full sm:w-auto">KEMBALI KE KATALOG</x-ui.button>
                    <x-ui.button wire:click="submitOrder" variant="primary" class="w-full sm:flex-1">KONFIRMASI PESANAN</x-ui.button>
                </div>
            </div>

            {{-- Right: Order Summary --}}
            <div class="md:col-span-1">
                <div class="sticky top-28">
                    <x-ui.card class="!p-0 overflow-hidden">
                        <div class="bg-slate-50 border-b border-slate-100 p-6">
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-900">RINGKASAN BIAYA</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex max-h-[40vh] flex-col gap-4 overflow-y-auto pr-2">
                                @foreach($cart as $id => $item)
                                    <div class="flex justify-between items-start text-sm border-b border-slate-50 pb-4 last:border-0 last:pb-0">
                                        <div class="break-words pr-4">
                                            <p class="font-bold text-slate-900">{{ strtoupper($item['name']) }}</p>
                                            <p class="mt-1 text-[10px] font-bold tracking-widest text-slate-400">{{ $item['qty'] }} UNIT X RP {{ number_format($item['price'], 0, ',', '.') }}</p>
                                        </div>
                                        <span class="font-black text-slate-900">RP {{ number_format($item['qty'] * $item['price'], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-6 border-t border-slate-100 pt-6 space-y-3">
                                <div class="flex justify-between text-xs font-bold tracking-widest uppercase text-slate-500">
                                    <span>SUBTOTAL ITEM</span>
                                    <span>RP {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                @if($discount > 0)
                                    <div class="flex justify-between text-xs font-black tracking-widest uppercase text-emerald-600">
                                        <span>DISKON MEMBER VIP</span>
                                        <span>- RP {{ number_format($discount, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                @if($fee > 0)
                                    <div class="flex justify-between text-xs font-bold tracking-widest uppercase text-slate-500">
                                        <span>BIAYA LAYANAN ANTAR</span>
                                        <span>+ RP {{ number_format($fee, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <div class="mt-6 border-t border-slate-900 pt-4 flex justify-between items-end">
                                    <span class="text-[10px] font-black tracking-[0.2em] uppercase text-slate-900">TOTAL AKHIR</span>
                                    <span class="text-2xl font-black text-primary-600">RP {{ number_format($grandTotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </x-ui.card>
                </div>
            </div>
        </div>

    {{-- Main Catalog --}}
    @else
        <div class="grid gap-8 md:grid-cols-3">
            {{-- Left: Catalog --}}
            <div class="md:col-span-2 space-y-6">
                {{-- Filters --}}
                <div class="flex flex-col gap-4 sm:flex-row">
                    <div class="flex-1">
                        <x-ui.input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama produk spesifik..." class="w-full" />
                    </div>
                    <div class="sm:w-64">
                        <select wire:model.live="categoryId" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-4 text-sm font-bold tracking-wide uppercase text-slate-900 transition-all focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none">
                            <option value="0">SEMUA KATEGORI</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ strtoupper($cat->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Product Grid --}}
                <div class="grid gap-6 sm:grid-cols-2">
                    @forelse($products as $product)
                        <x-ui.card class="flex flex-col justify-between group hover:border-primary-200 hover:shadow-lg transition-all duration-300">
                            <div>
                                <div class="mb-4">
                                    <span class="inline-block rounded-md bg-slate-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-widest text-slate-500">
                                        {{ $product->category->name ?? 'UMUM' }}
                                    </span>
                                </div>
                                <h3 class="font-black tracking-tight text-slate-900 text-xl leading-tight line-clamp-2 mb-2 group-hover:text-primary-600 transition-colors">{{ strtoupper($product->name) }}</h3>
                                <p class="text-lg font-bold text-primary-600">RP {{ number_format($product->price, 0, ',', '.') }}</p>
                                <p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">STOK GUDANG: {{ $product->stock }} UNIT</p>
                            </div>
                            <div class="mt-6">
                                <button wire:click="addToCart({{ $product->id }})" 
                                        class="w-full rounded-xl bg-slate-900 px-4 py-3 text-xs font-black uppercase tracking-widest text-white transition hover:bg-primary-600 active:scale-95">
                                    TAMBAHKAN KE DAFTAR PESANAN
                                </button>
                            </div>
                        </x-ui.card>
                    @empty
                        <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 py-24 text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">INVENTARIS KOSONG ATAU PRODUK TIDAK DITEMUKAN</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right: Active Cart --}}
            <div class="md:col-span-1">
                <div class="sticky top-28">
                    <x-ui.card class="!p-0 overflow-hidden">
                        <div class="border-b border-slate-100 p-6 flex items-center justify-between bg-white">
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-900">KERANJANG AKTIF</h3>
                            <span class="rounded bg-primary-100 px-2 py-0.5 text-[10px] font-black text-primary-700">{{ count($cart) }} ITEM</span>
                        </div>
                        
                        <div class="flex max-h-[50vh] flex-col gap-4 overflow-y-auto p-6 bg-slate-50/50">
                            @forelse($cart as $id => $item)
                                <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <div class="flex items-start justify-between">
                                        <p class="font-bold text-slate-900 break-words pr-4 leading-tight">{{ strtoupper($item['name']) }}</p>
                                        <button wire:click="removeItem({{ $id }})" class="text-[10px] font-black tracking-widest text-slate-300 hover:text-red-500 transition-colors">
                                            HAPUS
                                        </button>
                                    </div>
                                    <div class="flex items-center justify-between border-t border-slate-50 pt-3">
                                        <span class="font-black text-primary-600 tracking-tight">RP {{ number_format($item['price'], 0, ',', '.') }}</span>
                                        {{-- Qty Controls Typography Style --}}
                                        <div class="flex items-center gap-4">
                                            <button wire:click="decreaseQty({{ $id }})" class="text-xl font-black text-slate-300 hover:text-primary-600 transition-colors">&minus;</button>
                                            <span class="w-4 text-center text-sm font-black">{{ $item['qty'] }}</span>
                                            <button wire:click="increaseQty({{ $id }})" class="text-xl font-black text-slate-300 hover:text-primary-600 transition-colors">&plus;</button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-12 text-center">
                                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 leading-relaxed">BELUM ADA PRODUK<br/>DALAM DAFTAR PESANAN</p>
                                </div>
                            @endforelse
                        </div>

                        @if(count($cart) > 0)
                            <div class="border-t border-slate-100 bg-white p-6 relative z-10">
                                <div class="mb-6 flex justify-between text-xs font-bold tracking-widest uppercase text-slate-500">
                                    <span>ESTIMASI BIAYA</span>
                                    <span class="text-slate-900">RP {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <x-ui.button wire:click="toggleCheckout" variant="primary" class="w-full">
                                    LANJUTKAN KE PEMBAYARAN
                                </x-ui.button>
                            </div>
                        @endif
                    </x-ui.card>
                </div>
            </div>
        </div>
    @endif
</div>
