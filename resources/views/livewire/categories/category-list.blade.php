<div>
    <x-slot name="title">Daftar Kategori Produk</x-slot>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-3xl font-black tracking-tight text-slate-900">Kategori Produk.</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Klasifikasi hierarki produk untuk mempermudah pencarian.</p>
        </div>
        <div class="sm:w-64">
            <x-ui.button wire:click="openCreate" variant="primary" class="w-full">
                KATEGORI BARU
            </x-ui.button>
        </div>
    </div>

    {{-- Search --}}
    <x-ui.card class="mb-8 !p-4 bg-white border border-slate-200">
        <div class="relative">
            <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PENCARIAN KATEGORI</p>
            <x-ui.input wire:model.live.debounce.300ms="search" type="text" placeholder="KETIK KATA KUNCI..." class="w-full text-sm font-bold tracking-widest uppercase" />
        </div>
    </x-ui.card>

    {{-- Modal Form --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4 transition-opacity" x-data x-transition>
            <div class="relative w-full max-w-md transform overflow-hidden transition-all" @click.outside="$wire.resetForm()">
                <x-ui.card class="shadow-2xl">
                    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                        <h3 class="text-sm font-black uppercase tracking-[0.2em] text-slate-900">{{ $editingId ? 'FORM EDIT KATEGORI' : 'FORM KATEGORI BARU' }}</h3>
                        <button wire:click="resetForm" class="text-[10px] font-black tracking-widest text-slate-400 hover:text-red-500 transition-colors uppercase">
                            TUTUP
                        </button>
                    </div>

                    <form wire:submit="save" class="space-y-6">
                        <div>
                            <x-ui.label>NAMA KATEGORI BARU</x-ui.label>
                            <x-ui.input wire:model.live.debounce.300ms="name" type="text" class="w-full font-bold uppercase" />
                            @error('name') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-ui.label>URL SLUG (GENERATE OTOMATIS)</x-ui.label>
                            <x-ui.input wire:model="slug" type="text" class="w-full font-black tracking-widest text-slate-500 bg-slate-50 uppercase" readonly />
                            @error('slug') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                            <x-ui.button type="button" wire:click="resetForm" variant="secondary" class="w-full sm:w-auto">BATALKAN</x-ui.button>
                            <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">SIMPAN DATA</x-ui.button>
                        </div>
                    </form>
                </x-ui.card>
            </div>
        </div>
    @endif

    {{-- Table --}}
    <x-ui.card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">NAMA KATEGORI</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">URL SLUG</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">JUMLAH PRODUK TERTAUT</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 bg-white">
                    @forelse($categories as $category)
                        <tr class="transition-colors hover:bg-slate-50 group">
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors uppercase">{{ $category->name }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-xs font-black tracking-widest text-slate-400 uppercase">{{ $category->slug }}</td>
                            <td class="whitespace-nowrap px-6 py-5 text-center">
                                <span class="inline-flex py-1 px-3 rounded border border-slate-200 bg-slate-100 text-xs font-black text-slate-700">
                                    {{ $category->products_count }} ITEM
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button wire:click="openEdit({{ $category->id }})" class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-slate-900 hover:border-slate-900 transition-colors" title="Edit">
                                        EDIT
                                    </button>
                                    <button wire:click="delete({{ $category->id }})" wire:confirm="Data kategori ini akan dihapus secara permanen. Lanjutkan?" class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-red-600 hover:border-red-600 transition-colors" title="Delete">
                                        HAPUS
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA DATA KATEGORI YANG DITEMUKAN</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">{{ $categories->links() }}</div>
        @endif
    </x-ui.card>
</div>
