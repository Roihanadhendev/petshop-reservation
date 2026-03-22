<div>
    <x-slot name="title">Manajemen Pelanggan</x-slot>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-3xl font-black tracking-tight text-slate-900">Manajemen Pelanggan.</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Pusat data pelanggan, status keanggotaan, dan preferensi kontak.</p>
        </div>
        <div class="sm:w-64">
            <x-ui.button wire:click="openCreate" variant="primary" class="w-full">
                PELANGGAN BARU
            </x-ui.button>
        </div>
    </div>

    {{-- Search --}}
    <x-ui.card class="mb-8 !p-4 bg-white border border-slate-200">
        <div class="relative">
            <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PENCARIAN (NAMA / KONTAK)</p>
            <x-ui.input wire:model.live.debounce.300ms="search" type="text" placeholder="KETIK PENCARIAN..." class="w-full text-sm font-bold tracking-widest uppercase" />
        </div>
    </x-ui.card>

    {{-- Modal Form --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4 transition-opacity" x-data x-transition>
            <div class="relative w-full max-w-lg transform overflow-hidden transition-all" @click.outside="$wire.resetForm()">
                <x-ui.card class="shadow-2xl">
                    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                        <h3 class="text-sm font-black uppercase tracking-[0.2em] text-slate-900">{{ $editingId ? 'FORM EDIT PELANGGAN' : 'FORM PELANGGAN BARU' }}</h3>
                        <button wire:click="resetForm" class="text-[10px] font-black tracking-widest text-slate-400 hover:text-red-500 transition-colors uppercase">
                            TUTUP
                        </button>
                    </div>

                    <form wire:submit="save" class="space-y-6">
                        <div>
                            <x-ui.label>NAMA LENGKAP PELANGGAN</x-ui.label>
                            <x-ui.input wire:model="name" type="text" class="w-full font-bold uppercase" />
                            @error('name') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-ui.label>NOMOR WHATSAPP (KONTAK)</x-ui.label>
                            <x-ui.input wire:model="wa_number" type="text" class="w-full font-black tracking-widest" placeholder="08XXXXXXXXXX" />
                            @error('wa_number') <p class="mt-2 text-xs font-bold text-red-600 uppercase">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-ui.label>ALAMAT LENGKAP</x-ui.label>
                            <x-ui.input wire:model="address" type="text" class="w-full font-medium" />
                        </div>
                        <div class="flex items-center gap-3 bg-slate-50 p-4 rounded border border-slate-100 mt-2">
                            <input wire:model="is_member" type="checkbox" id="is_member" class="h-5 w-5 rounded border-slate-300 text-primary-600 focus:ring-primary-500 bg-white">
                            <label for="is_member" class="text-xs font-black uppercase tracking-widest text-slate-700 cursor-pointer">STATUS MEMBER AKTIF (DISKON 5%)</label>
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

    {{-- Pet Management Modal --}}
    @if($showPetModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4 transition-opacity" x-data="{ adding: false }" x-transition>
            <div class="relative w-full max-w-2xl transform overflow-hidden transition-all" @click.outside="$wire.closePetManager()">
                <x-ui.card class="shadow-2xl">
                    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                        <h3 class="text-sm font-black uppercase tracking-[0.2em] text-slate-900">MANAJEMEN HEWAN PELIHARAAN</h3>
                        <button wire:click="closePetManager" class="text-[10px] font-black tracking-widest text-slate-400 hover:text-red-500 transition-colors uppercase">
                            TUTUP
                        </button>
                    </div>

                    {{-- Add New Pet Form --}}
                    <div class="mb-6 rounded-xl bg-slate-50 p-4 border border-slate-200" x-show="adding" style="display: none;" x-collapse>
                        <form wire:submit="savePet" class="flex flex-col sm:flex-row gap-4 items-end">
                            <div class="flex-1 w-full">
                                <x-ui.label>NAMA HEWAN</x-ui.label>
                                <x-ui.input wire:model="newPetName" type="text" class="w-full text-sm font-bold uppercase" placeholder="Nama..." required />
                                @error('newPetName') <span class="text-[10px] text-red-500 font-bold block mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="w-full sm:w-48">
                                <x-ui.label>SPESIES</x-ui.label>
                                <x-ui.input tag="select" wire:model="newPetSpecies" class="w-full text-sm font-bold uppercase" required>
                                    <option value="dog">ANJING</option>
                                    <option value="cat">KUCING</option>
                                    <option value="bird">BURUNG</option>
                                    <option value="other">LAINNYA</option>
                                </x-ui.input>
                                @error('newPetSpecies') <span class="text-[10px] text-red-500 font-bold block mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="w-full sm:w-auto flex gap-2">
                                <x-ui.button type="button" @click="adding = false" variant="secondary" class="!px-3 text-xs">BATAL</x-ui.button>
                                <x-ui.button type="submit" variant="primary" class="!px-4 text-xs">SIMPAN</x-ui.button>
                            </div>
                        </form>
                    </div>

                    {{-- List Pets --}}
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xs font-black tracking-widest text-slate-500 uppercase">DAFTAR HEWAN PELIHARAAN</h4>
                        <button @click="adding = true" x-show="!adding" class="text-[10px] font-black uppercase tracking-widest text-primary-600 hover:text-primary-800 transition-colors">
                            [+] TAMBAH HEWAN
                        </button>
                    </div>

                    <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
                        @forelse($customerPets as $pet)
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 p-4 transition-colors hover:bg-slate-50">
                                <div>
                                    <p class="text-sm font-black text-slate-900 uppercase tracking-widest">{{ $pet->name }}</p>
                                    <p class="text-[10px] font-bold tracking-[0.2em] text-slate-400 mt-1 uppercase">{{ $pet->species }}</p>
                                </div>
                                <button wire:click="deletePet({{ $pet->id }})" wire:confirm="Hapus hewan ini?" class="text-[10px] font-black uppercase tracking-widest text-red-500 hover:text-red-700 transition-colors">
                                    [X] HAPUS
                                </button>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-400">
                                <p class="text-[10px] font-black tracking-[0.2em] uppercase">BELUM ADA DATA HEWAN</p>
                            </div>
                        @endforelse
                    </div>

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
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">NAMA & DOMISILI</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">WHATSAPP (KONTAK)</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">STATUS KEANGGOTAAN</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 bg-white">
                    @forelse($customers as $customer)
                        <tr class="transition-colors hover:bg-slate-50 group">
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors uppercase">{{ $customer->name }}</p>
                                <p class="text-[10px] font-bold tracking-widest text-slate-400 mt-1 uppercase">{{ $customer->address ?? 'TIDAK ADA DATA ALAMAT' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-sm font-black tracking-widest text-slate-600">{{ $customer->wa_number }}</td>
                            <td class="whitespace-nowrap px-6 py-5 text-center">
                                @if($customer->is_member)
                                    <span class="inline-flex py-1 px-2 rounded border border-emerald-200 bg-emerald-50 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-700">
                                        MEMBER AKTIF
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold tracking-[0.2em] text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button wire:click="openPetManager({{ $customer->id }})" class="text-[10px] font-black uppercase tracking-widest text-primary-600 border-b border-transparent hover:text-primary-800 hover:border-primary-800 transition-colors" title="Manage Pets">
                                        HEWAN ({{ $customer->pets_count }})
                                    </button>
                                    <button wire:click="openEdit({{ $customer->id }})" class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-slate-900 hover:border-slate-900 transition-colors" title="Edit">
                                        EDIT
                                    </button>
                                    <button wire:click="delete({{ $customer->id }})" wire:confirm="Data pelanggan ini akan dihapus secara permanen. Lanjutkan?" class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-transparent hover:text-red-600 hover:border-red-600 transition-colors" title="Delete">
                                        HAPUS
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA DATA PELANGGAN YANG DITEMUKAN</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">{{ $customers->links() }}</div>
        @endif
    </x-ui.card>
</div>
