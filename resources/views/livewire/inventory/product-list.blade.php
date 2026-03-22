<div>
    <x-slot name="title">Inventaris Produk</x-slot>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-3xl font-black tracking-tight text-slate-900">Inventaris Produk.</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Manajemen data katalog, kontrol stok, dan harga pokok produk.</p>
        </div>
        <div class="sm:w-64">
            <a href="{{ route('inventory.create') }}" wire:navigate class="block">
                <x-ui.button variant="primary" class="w-full">TAMBAH PRODUK BARU</x-ui.button>
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <x-ui.card class="mb-8 !p-4 flex flex-col gap-4 sm:flex-row sm:items-center bg-white">
        <div class="flex-1">
            <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PENCARIAN (SKU/NAMA)</p>
            <x-ui.input wire:model.live.debounce.300ms="search" type="text" placeholder="KETIK KATA KUNCI..." class="w-full text-sm font-bold tracking-widest uppercase" />
        </div>
        <div class="sm:w-1/3">
            <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">FILTER KATEGORI</p>
            <select wire:model.live="categoryFilter" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-4 text-xs font-bold tracking-widest uppercase text-slate-900 transition-all focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none cursor-pointer">
                <option value="">SEMUA KATEGORI</option>
                @foreach($this->categories as $cat)
                    <option value="{{ $cat->id }}">{{ strtoupper($cat->name) }}</option>
                @endforeach
            </select>
        </div>
    </x-ui.card>

    {{-- Table --}}
    <x-ui.card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">KODE SKU</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">NAMA PRODUK</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">KATEGORI</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">KAPASITAS STOK</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">HARGA JUAL</th>
                        @can('view-cost-price')
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">HARGA POKOK</th>
                        @endcan
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 bg-white">
                    @forelse($products as $product)
                        <tr class="transition-colors hover:bg-slate-50 group">
                            <td class="whitespace-nowrap px-6 py-5 text-xs font-black tracking-widest text-slate-500">{{ strtoupper($product->sku) }}</td>
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors uppercase">{{ $product->name }}</p>
                                <p class="text-[10px] font-bold tracking-widest text-slate-400 mt-1 uppercase">DIST: {{ $product->supplier->name ?? 'TANPA DISTRIBUTOR' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5">
                                <span class="inline-flex rounded border border-slate-200 bg-slate-100 px-2 py-1 text-[10px] font-black uppercase tracking-widest text-slate-600">{{ $product->category->name ?? 'UMUM' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-center">
                                @if($product->isLowStock())
                                    <span class="inline-flex items-center rounded border border-red-200 bg-red-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-700">
                                        STOK KRITIS: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="text-xs font-black text-slate-900">{{ $product->stock }} UNIT</span>
                                @endif
                                
                                {{-- Pending Order Indicator --}}
                                @if($product->orders->count() > 0)
                                    <div class="mt-2 text-center">
                                        <span class="inline-flex rounded border border-primary-200 bg-primary-50 px-2 py-1 text-[9px] font-black uppercase tracking-[0.2em] text-primary-700">
                                            OTW: {{ $product->orders->first()->requested_quantity }} UNIT
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-right text-sm font-black text-primary-600">RP {{ number_format($product->price, 0, ',', '.') }}</td>
                            @can('view-cost-price')
                            <td class="whitespace-nowrap px-6 py-5 text-right text-xs font-bold text-slate-400">RP {{ number_format($product->cost_price, 0, ',', '.') }}</td>
                            @endcan
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    @if($product->orders->count() > 0)
                                        {{-- Confirm Receipt Action --}}
                                        <button wire:click="confirmReceipt({{ $product->orders->first()->id }})" class="text-[10px] font-black uppercase tracking-widest text-emerald-600 border-b border-transparent hover:border-emerald-600 transition-colors" title="Confirm Receipt">
                                            TERIMA STOK
                                        </button>
                                        <a href="{{ $product->orders->first()->wa_link }}" target="_blank" class="text-[10px] font-black uppercase tracking-widest text-primary-600 border-b border-transparent hover:border-primary-600 transition-colors" title="Open WhatsApp">
                                            WHATSAPP
                                        </a>
                                    @else
                                        {{-- Order Stock Action --}}
                                        <button wire:click="openStockOrderModal({{ $product->id }})" class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-primary-600 hover:border-primary-600 transition-colors" title="Order Stock">
                                            ORDER RESTOCK
                                        </button>
                                    @endif
                                    
                                    <a href="{{ route('inventory.edit', $product) }}" wire:navigate class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-slate-900 hover:border-slate-900 transition-colors" title="Edit">
                                        EDIT
                                    </a>
                                    <button wire:click="delete({{ $product->id }})" wire:confirm="Data produk ini akan dihapus secara permanen. Lanjutkan?" class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-red-600 hover:border-red-600 transition-colors" title="Delete">
                                        HAPUS
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA REKAMAN DATA PRODUK DALAM SISTEM</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">
                {{ $products->links() }}
            </div>
        @endif
    </x-ui.card>

    {{-- Order Stock Modal --}}
    @if($showStockOrderModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <x-ui.card class="relative w-full max-w-md transform overflow-hidden shadow-2xl transition-all">
                <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="text-sm font-black uppercase tracking-[0.2em] text-slate-900" id="modal-title">FORMULIR REQUEST RESTOCK</h3>
                    <button wire:click="$set('showStockOrderModal', false)" class="text-[10px] font-black tracking-widest text-slate-400 hover:text-red-500 transition-colors uppercase">
                        TUTUP
                    </button>
                </div>
                
                <form wire:submit.prevent="submitStockOrder">
                    <div class="mb-8">
                        <x-ui.label>KUANTITAS PEMESANAN (UNIT)</x-ui.label>
                        <x-ui.input wire:model="orderQuantity" type="number" id="orderQuantity" min="1" required class="w-full text-center text-xl" />
                        @error('orderQuantity') <span class="mt-2 block text-xs font-bold text-red-600">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-slate-100">
                        <x-ui.button type="button" wire:click="$set('showStockOrderModal', false)" variant="secondary" class="w-full sm:w-auto">
                            BATALKAN
                        </x-ui.button>
                        <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                            PROSES PESANAN STOK
                        </x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    @endif
</div>
