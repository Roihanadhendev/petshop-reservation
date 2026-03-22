<div>
    <x-slot name="title">Reservasi Pet Hotel</x-slot>

    <div class="mb-8">
        <h2 class="text-3xl font-black tracking-tight text-slate-900">Pet Hotel Booking.</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">Pesan kamar untuk inap peliharaan. Waktu check-out maksimal pukul 12:00 PM.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-5">
        <div class="lg:col-span-3">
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

                    {{-- Dates --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-ui.label for="checkIn">TANGGAL CHECK-IN</x-ui.label>
                            <x-ui.input wire:model.live="checkIn" type="date" id="checkIn" min="{{ date('Y-m-d') }}" />
                            @error('checkIn') <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-ui.label for="checkOut">TANGGAL CHECK-OUT</x-ui.label>
                            <x-ui.input wire:model.live="checkOut" type="date" id="checkOut" min="{{ $checkIn ? date('Y-m-d', strtotime($checkIn . ' +1 day')) : date('Y-m-d') }}" />
                            @error('checkOut') <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Room Selection --}}
                    <div class="border-t border-slate-100 pt-6 mt-6">
                        <h3 class="mb-4 text-xs font-black uppercase tracking-[0.2em] text-slate-900">KETERSEDIAAN KAMAR</h3>
                        
                        @if(empty($checkIn) || empty($checkOut))
                            <div class="rounded-xl bg-slate-50 p-6 text-center border border-slate-200">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PILIH TANGGAL CHECK-IN DAN CHECK-OUT UNTUK MELIHAT KAMAR.</p>
                            </div>
                        @else
                            @if(count($availableRooms) === 0)
                                <div class="rounded-xl border border-red-200 bg-red-50 p-6 text-center shadow-sm">
                                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-700">TIDAK ADA KAMAR TERSEDIA UNTUK TANGGAL PILIHAN</p>
                                </div>
                            @else
                                <div class="grid gap-4 sm:grid-cols-2">
                                    @foreach($availableRooms as $room)
                                        <label class="relative flex cursor-pointer rounded-2xl border p-5 transition-all {{ $roomId == $room['id'] ? 'border-primary-500 bg-primary-50 ring-2 ring-primary-500/20 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:shadow-sm' }}">
                                            <input type="radio" wire:model.live="roomId" value="{{ $room['id'] }}" class="sr-only">
                                            <div class="flex w-full flex-col justify-between">
                                                <div class="flex items-start justify-between mb-3 border-b border-slate-100 pb-3">
                                                    <p class="text-xl font-black text-slate-900 tracking-tight">{{ $room['room_number'] }}</p>
                                                    <span class="inline-flex rounded border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-black tracking-widest text-slate-500 uppercase">{{ $room['type'] }}</span>
                                                </div>
                                                <p class="text-xs font-bold text-slate-500 tracking-widest">Rp {{ number_format($room['price'], 0, ',', '.') }} / MALAM</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                            @error('roomId') <p class="mt-2 text-[10px] font-black tracking-widest text-red-600 uppercase">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    {{-- Notes --}}
                    <div class="pt-2 border-t border-slate-100 mt-6">
                        <x-ui.label for="notes">CATATAN TAMBAHAN (OPSIONAL)</x-ui.label>
                        <x-ui.input tag="textarea" wire:model="notes" id="notes" rows="2" placeholder="INSTRUKSI MAKAN, OBAT, DLL..." />
                    </div>

                    <div class="pt-6 border-t border-slate-100">
                        <x-ui.button type="submit" variant="primary" class="w-full" :disabled="empty($roomId)">
                            KONFIRMASI RESERVASI HOTEL
                        </x-ui.button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
