<div>
    <x-slot name="title">Reservasi Grooming</x-slot>

    <div class="mb-8">
        <h2 class="text-3xl font-black tracking-tight text-slate-900">Reservasi Grooming.</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">Jadwalkan sesi grooming untuk hewan peliharaan (Maksimal 5 per hari).</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <x-ui.card class="!p-6 border-slate-200">
            <form wire:submit="book" class="space-y-6">
                {{-- Pet Selection --}}
                <div>
                    <x-ui.label for="petId">PILIH HEWAN PELIHARAAN</x-ui.label>
                    <x-ui.input tag="select" wire:model.live="petId" id="petId">
                        <option value="">-- PILIH HEWAN --</option>
                        @foreach($this->pets as $pet)
                            <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }}) - PEMILIK: {{ $pet->customer->name }}</option>
                        @endforeach
                    </x-ui.input>
                    @error('petId') <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                {{-- Date Picker with Validation --}}
                <div>
                    <x-ui.label for="scheduledDate">TANGGAL JADWAL</x-ui.label>
                    <x-ui.input wire:model.live="scheduledDate" type="date" id="scheduledDate" min="{{ date('Y-m-d') }}" class="{{ $isSlotFull ? '!border-red-500 !bg-red-50 !ring-red-500 text-red-700' : '' }}" />
                    @error('scheduledDate') <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase">{{ $message }}</p> @enderror
                    @if($scheduledDate && !$isSlotFull)
                        <p class="mt-2 text-[10px] font-black tracking-widest text-emerald-600 uppercase flex items-center gap-2">
                            <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded">TERSEDIA</span> SLOT KOSONG UNTUK TANGGAL INI.
                        </p>
                    @elseif($isSlotFull)
                        <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase flex items-center gap-2">
                            <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded">PENUH</span> JADWAL TELAH MENCAPAI BATAS MAKSIMAL.
                        </p>
                    @endif
                </div>

                {{-- Notes --}}
                <div>
                    <x-ui.label for="notes">CATATAN TAMBAHAN (OPSIONAL)</x-ui.label>
                    <x-ui.input tag="textarea" wire:model="notes" id="notes" rows="3" placeholder="KEBUTUHAN KHUSUS, MISAL: AGRESIF SAAT POTONG KUKU..." />
                    @error('notes') <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase">{{ $message }}</p> @enderror
                </div>

                <div class="pt-6 border-t border-slate-100">
                    <x-ui.button type="submit" variant="primary" class="w-full" :disabled="$isSlotFull || empty($scheduledDate) || empty($petId)">
                        KONFIRMASI RESERVASI GROOMING
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
        
        {{-- Info Panel --}}
        <div>
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-8">
                <h3 class="mb-4 text-xs font-black uppercase tracking-[0.2em] text-slate-900 border-b border-slate-200 pb-4">KEBIJAKAN GROOMING</h3>
                <ul class="space-y-4 text-xs font-bold tracking-widest text-slate-600 uppercase">
                    <li class="flex items-start gap-3">
                        <span class="text-primary-600 font-black mt-0.5">[1]</span>
                        <span>KAMI HANYA MENERIMA MAKSIMAL <strong class="text-slate-900">5 SESI GROOMING PER HARI</strong> UNTUK MENJAGA KUALITAS.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary-600 font-black mt-0.5">[2]</span>
                        <span>MOHON ANTARKAN HEWAN PELIHARAAN SEBELUM PUKUL <strong class="text-slate-900">10:00 PAGI</strong> PADA TANGGAL JADWAL.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary-600 font-black mt-0.5">[3]</span>
                        <span>UNTUK HEWAN AGRESIF ATAU BERKUTU, BIAYA SANITASI TAMBAHAN MUNGKIN BERLAKU SAAT CHECKOUT.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
