<div>
    <x-slot name="title">{{ $product?->exists ? 'EDIT PRODUK' : 'TAMBAH PRODUK BARU' }}</x-slot>

    <div class="mb-8">
        <a href="{{ route('inventory.index') }}" wire:navigate class="inline-block text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-primary-600 transition-colors mb-4 cursor-pointer">
            KEMBALI KE INVENTARIS
        </a>
        <h2 class="text-3xl font-black tracking-tight text-slate-900">{{ $product?->exists ? 'Edit Produk.' : 'Produk Baru.' }}</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">Lengkapi detail form di bawah ini untuk {{ $product?->exists ? 'memperbarui informasi' : 'mendaftarkan' }} produk pada sistem POS.</p>
    </div>

    <form wire:submit="save" class="mx-auto max-w-3xl">
        <x-ui.card>
            <div class="grid gap-8 sm:grid-cols-2">
                {{-- Name --}}
                <div class="sm:col-span-2">
                    <x-ui.label>NAMA DOMINAN PRODUK</x-ui.label>
                    <x-ui.input wire:model="name" type="text" id="name" class="w-full text-base font-bold uppercase placeholder-slate-300" placeholder="CONTOH: WHISKAS TUNA 1KG" />
                    @error('name') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- SKU --}}
                <div>
                    <x-ui.label>KODE SKU (IDENTIFIKATOR)</x-ui.label>
                    <x-ui.input wire:model="sku" type="text" id="sku" class="w-full text-base font-black tracking-widest uppercase placeholder-slate-300 bg-slate-50" placeholder="KODE-UNIK-001" />
                    @error('sku') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Category --}}
                <div>
                    <x-ui.label>KATEGORI BARANG</x-ui.label>
                    <select wire:model="category_id" id="category_id" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-4 text-sm font-bold tracking-widest uppercase text-slate-900 transition-all focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none cursor-pointer">
                        <option value="">PILIH KATEGORI UMUM</option>
                        @foreach($this->categories as $cat)
                            <option value="{{ $cat->id }}">{{ strtoupper($cat->name) }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Supplier --}}
                <div>
                    <x-ui.label>PIHAK DISTRIBUTOR / SUPPLIER</x-ui.label>
                    <select wire:model="supplier_id" id="supplier_id" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-4 text-sm font-bold tracking-widest uppercase text-slate-900 transition-all focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 appearance-none cursor-pointer">
                        <option value="">PILIH DISTRIBUTOR</option>
                        @foreach($this->suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ strtoupper($sup->name) }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Price --}}
                <div>
                    <x-ui.label>HARGA JUAL PELANGGAN (RP)</x-ui.label>
                    <x-ui.input wire:model="price" type="number" step="1" id="price" class="w-full font-black text-primary-600" placeholder="0" />
                    @error('price') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Cost Price --}}
                <div>
                    <x-ui.label>HARGA POKOK PEMBELIAN (RP)</x-ui.label>
                    <x-ui.input wire:model="cost_price" type="number" step="1" id="cost_price" class="w-full font-black text-slate-600" placeholder="0" />
                    @error('cost_price') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Stock --}}
                <div>
                    <x-ui.label>KAPASITAS STOK AWAL</x-ui.label>
                    <x-ui.input wire:model="stock" type="number" min="0" id="stock" class="w-full font-bold text-center" />
                    @error('stock') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Min Stock --}}
                <div>
                    <x-ui.label>BATAS MINIMAL PERINGATAN STOK</x-ui.label>
                    <x-ui.input wire:model="min_stock" type="number" min="0" id="min_stock" class="w-full font-bold text-center text-red-600 bg-red-50" />
                    @error('min_stock') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-4">
                <a href="{{ route('inventory.index') }}" wire:navigate class="w-full sm:w-auto text-center">
                    <x-ui.button type="button" variant="secondary" class="w-full">BATALKAN</x-ui.button>
                </a>
                <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                    {{ $product?->exists ? 'SIMPAN PEMBARUAN' : 'DAFTARKAN PRODUK' }}
                </x-ui.button>
            </div>
        </x-ui.card>
    </form>
</div>
