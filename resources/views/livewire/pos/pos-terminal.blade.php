<div>
    <x-slot name="title">Point of Sale</x-slot>

    <div class="grid gap-8 lg:grid-cols-5">
        {{-- Left: Product Search & Results --}}
        <div class="lg:col-span-3">
            <x-ui.card class="h-full !p-0 overflow-hidden flex flex-col">
                <div class="p-6 bg-slate-50 border-b border-slate-100">
                    <p class="mb-4 text-[10px] font-black uppercase tracking-[0.2em] text-primary-600">PENCARIAN KATALOG</p>
                    <x-ui.input wire:model.live.debounce.300ms="search" type="text" placeholder="KETIK NAMA ATAU SKU PRODUK..." class="w-full text-sm font-bold tracking-widest uppercase bg-white" autofocus />
                </div>

                {{-- Search Results --}}
                <div class="p-6 flex-1 overflow-y-auto">
                    @if(strlen($search) >= 2)
                        <div class="space-y-4">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">HASIL PENCARIAN</p>
                            @forelse($this->searchResults as $product)
                                <button wire:click="addToCart({{ $product->id }})"
                                        class="group flex w-full items-center justify-between rounded-xl border-2 border-slate-100 p-5 text-left transition-all hover:border-primary-500 hover:bg-primary-50">
                                    <div>
                                        <p class="text-sm font-black text-slate-900 group-hover:text-primary-700 transition-colors uppercase">{{ $product->name }}</p>
                                        <p class="mt-1 text-[10px] font-bold tracking-widest text-slate-400">{{ strtoupper($product->sku) }} — STOK: {{ $product->stock }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-base font-black text-primary-600">RP {{ number_format($product->price, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-[10px] font-black tracking-widest text-slate-300 group-hover:text-primary-400 uppercase transition-colors">TAMBAH</p>
                                    </div>
                                </button>
                            @empty
                                <div class="py-12 text-center border-2 border-dashed border-slate-200 rounded-xl">
                                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PRODUK "{{ strtoupper($search) }}" TIDAK DITEMUKAN</p>
                                </div>
                            @endforelse
                        </div>
                    @else
                        <div class="py-12 text-center h-full flex items-center justify-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-300">KETIK MINIMAL 2 KARAKTER UNTUK PENCARIAN</p>
                        </div>
                    @endif
                </div>
            </x-ui.card>
        </div>

        {{-- Right: Cart & Checkout --}}
        <div class="lg:col-span-2">
            <div class="sticky top-20 space-y-6">
                {{-- Customer Selection --}}
                <x-ui.card>
                    <x-ui.label>PELANGGAN TRANSAKSI</x-ui.label>
                    <select wire:model.live="customerId" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-4 text-xs font-bold tracking-widest uppercase text-slate-900 transition-all focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none cursor-pointer">
                        <option value="">PELANGGAN UMUM (WALK-IN)</option>
                        @foreach($this->customers as $customer)
                            <option value="{{ $customer->id }}">
                                {{ strtoupper($customer->name) }} {{ $customer->is_member ? '— MEMBER VIP' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @if($this->selectedCustomer?->is_member)
                        <div class="mt-4 rounded border border-emerald-200 bg-emerald-50 p-3 text-center">
                            <p class="text-[10px] font-black uppercase tracking-widest text-emerald-700">STATUS VIP AKTIF — DISKON 5%</p>
                        </div>
                    @endif
                </x-ui.card>

                {{-- Cart --}}
                <x-ui.card class="!p-0 overflow-hidden flex flex-col max-h-[60vh]">
                    <div class="border-b border-slate-100 p-6 flex items-center justify-between bg-white">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-900">KERANJANG TRANSAKSI</h3>
                        <span class="rounded bg-primary-100 px-2.5 py-1 text-[10px] font-black tracking-widest text-primary-700">{{ count($cart) }} ITEM</span>
                    </div>

                    @if(empty($cart))
                        <div class="px-6 py-16 text-center bg-slate-50/50 flex-1">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-300">KERANJANG KOSONG</p>
                        </div>
                    @else
                        <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4 bg-slate-50/50">
                            @foreach($cart as $index => $item)
                                <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                    <div class="flex items-start justify-between">
                                        <p class="text-xs font-black uppercase tracking-wide text-slate-900 break-words pr-2 line-clamp-2">{{ $item['name'] }}</p>
                                        <button wire:click="removeFromCart({{ $index }})" class="text-[10px] font-black tracking-widest text-slate-300 hover:text-red-500 transition-colors">
                                            HAPUS
                                        </button>
                                    </div>
                                    <div class="text-[10px] font-bold text-slate-400">RP {{ number_format($item['price'], 0, ',', '.') }} AKTUAL</div>
                                    <div class="flex items-center justify-between border-t border-slate-50 pt-3">
                                        <div class="flex items-center gap-3">
                                            <button wire:click="updateQty({{ $index }}, {{ $item['qty'] - 1 }})" class="h-6 w-6 rounded bg-slate-100 text-sm font-black text-slate-400 hover:bg-slate-200 hover:text-slate-700 transition-colors">&minus;</button>
                                            <span class="w-4 text-center text-xs font-black">{{ $item['qty'] }}</span>
                                            <button wire:click="updateQty({{ $index }}, {{ $item['qty'] + 1 }})" class="h-6 w-6 rounded bg-slate-100 text-sm font-black text-slate-400 hover:bg-slate-200 hover:text-slate-700 transition-colors">&plus;</button>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-black text-primary-600">RP {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Totals --}}
                    <div class="border-t border-slate-100 bg-white p-6 relative z-10 space-y-3">
                        <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-slate-500">
                            <span>SUBTOTAL ITEM</span>
                            <span>RP {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($this->discountAmount > 0)
                            <div class="flex justify-between text-[10px] font-black uppercase tracking-widest text-emerald-600">
                                <span>DISKON VIP (5%)</span>
                                <span>- RP {{ number_format($this->discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-slate-900 pt-4 items-end">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-900">NILAI AKHIR</span>
                            <span class="text-2xl font-black tracking-tight text-primary-600">RP {{ number_format($this->finalTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Payment Method & Checkout --}}
                    <div class="border-t border-slate-100 bg-slate-50 p-6 space-y-4">
                        <div>
                            <x-ui.label>METODE PEMBAYARAN VIA KASIR</x-ui.label>
                            <select wire:model="paymentMethod" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-4 text-xs font-bold tracking-widest uppercase text-slate-900 transition-all focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none">
                                <option value="cash">TUNAI KASIR</option>
                                <option value="transfer">TRANSFER BANK INTERNET</option>
                                <option value="qris">SCAN QRIS DIGITAL</option>
                            </select>
                        </div>
                        <x-ui.button wire:click="checkout" wire:loading.attr="disabled" variant="primary" class="w-full shadow-lg"
                                :disabled="empty($cart)">
                            <span wire:loading.remove wire:target="checkout">PROSES TRANSAKSI</span>
                            <span wire:loading wire:target="checkout" class="tracking-[0.2em]">MEMPROSES...</span>
                        </x-ui.button>
                    </div>
                </x-ui.card>

                {{-- Last Transaction Link --}}
                @if($lastTransactionId)
                    <div class="pt-2 text-center">
                        <a href="{{ route('receipt.show', $lastTransactionId) }}" target="_blank"
                           class="inline-block text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-primary-600 transition-colors border-b border-dashed border-slate-300 hover:border-primary-300">
                            CETAK INVOICE TERAKHIR
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
