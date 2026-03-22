<div class="space-y-12 max-w-3xl mx-auto" x-data="{ tab: @entangle('serviceType') }">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black tracking-tight text-slate-900">Reservasi Layanan.</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">Pilih jenis layanan, masukkan detail pet Anda, dan tentukan jadwal kunjungan secara mandiri.</p>
    </div>

    {{-- Success Banner --}}
    @if($showSuccess)
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-center" x-data="{ show: true }" x-show="show" x-transition>
            <h3 class="text-lg font-black uppercase tracking-widest text-emerald-800">RESERVASI BERHASIL</h3>
            <p class="mt-2 text-sm text-emerald-700">{{ $successMessage }}</p>
        </div>
    @endif

    <form wire:submit="submitBooking" class="space-y-8">
        
        {{-- STEP 1: SERVICE SELECTION --}}
        <section class="space-y-4">
            <span class="text-[10px] font-black uppercase tracking-widest text-primary-600">LANGKAH 1 — PILIH LAYANAN</span>
            <div class="grid grid-cols-2 gap-4">
                <button type="button" wire:click="$set('serviceType', 'grooming')"
                        class="flex flex-col items-start justify-between rounded-2xl border-2 p-6 transition-all duration-200 min-h-[120px] {{ $serviceType === 'grooming' ? 'border-primary-500 bg-primary-50' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                    <span class="text-2xl font-black uppercase tracking-tighter {{ $serviceType === 'grooming' ? 'text-primary-700' : 'text-slate-400' }}">GROOMING</span>
                    <span class="mt-4 text-[10px] font-bold uppercase tracking-widest text-slate-500">MAKS 5 SLOT / HARI</span>
                </button>
                <button type="button" wire:click="$set('serviceType', 'hotel')"
                        class="flex flex-col items-start justify-between rounded-2xl border-2 p-6 transition-all duration-200 min-h-[120px] {{ $serviceType === 'hotel' ? 'border-primary-500 bg-primary-50' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                    <span class="text-2xl font-black uppercase tracking-tighter {{ $serviceType === 'hotel' ? 'text-primary-700' : 'text-slate-400' }}">PET HOTEL</span>
                    <span class="mt-4 text-[10px] font-bold uppercase tracking-widest text-slate-500">PENGINAPAN VIP</span>
                </button>
            </div>
        </section>

        {{-- STEP 2: PET DETAIL (Only show if service selected) --}}
        @if($serviceType)
        <section class="space-y-4 border-t border-slate-200 pt-8" x-transition>
            <span class="text-[10px] font-black uppercase tracking-widest text-primary-600">LANGKAH 2 — DETAIL PELIHARAAN</span>
            <x-ui.card class="space-y-6">
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <x-ui.label>Nama Peliharaan</x-ui.label>
                        <x-ui.input type="text" wire:model.live="petName" placeholder="Ketik nama hewan" />
                        @error('petName') <span class="mt-2 block text-xs font-bold text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <x-ui.label>Spesies</x-ui.label>
                        <select wire:model="petSpecies" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-4 text-base font-semibold text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 appearance-none">
                            <option value="dog">ANJING</option>
                            <option value="cat">KUCING</option>
                            <option value="bird">BURUNG</option>
                            <option value="other">LAINNYA</option>
                        </select>
                    </div>
                </div>
                <div>
                    <x-ui.label>Catatan Khusus (Opsional)</x-ui.label>
                    <textarea wire:model="notes" rows="2" placeholder="Informasi alergi atau kebiasaan khusus..." class="w-full rounded-xl border border-slate-300 bg-white p-4 text-base text-slate-900 transition-all focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"></textarea>
                </div>
            </x-ui.card>
        </section>
        @endif

        {{-- STEP 3: DATE & SLOT SELECTION --}}
        @if($serviceType && strlen($petName) > 1)
        <section class="space-y-4 border-t border-slate-200 pt-8" x-transition>
            <span class="text-[10px] font-black uppercase tracking-widest text-primary-600">LANGKAH 3 — PENJADWALAN</span>
            <x-ui.card class="space-y-6">
                
                {{-- Grooming Schedule --}}
                @if($serviceType === 'grooming')
                    <div>
                        <x-ui.label>Tanggal Reservasi Grooming</x-ui.label>
                        <div x-data x-init="
                            flatpickr($refs.groomingPicker, {
                                dateFormat: 'Y-m-d', minDate: 'today', disableMobile: true,
                                onChange: function(selectedDates, dateStr) { $wire.set('groomingDate', dateStr); }
                            })
                        ">
                            <x-ui.input x-ref="groomingPicker" type="text" placeholder="PILIH TANGGAL" class="cursor-pointer font-bold tracking-widest uppercase" readonly />
                        </div>
                        @error('groomingDate') <span class="mt-2 block text-xs font-bold text-red-500">{{ $message }}</span> @enderror

                        @if($groomingDate)
                            <div class="mt-4 rounded-xl {{ $groomingSlotsLeft === 0 ? 'bg-red-50 border-red-200' : 'bg-primary-50 border-primary-200' }} border p-4 text-center">
                                @if($groomingSlotsLeft === 0)
                                    <p class="text-xs font-black uppercase tracking-widest text-red-700">KAPASITAS PENUH (0 SLOT)</p>
                                @else
                                    <p class="text-xs font-black uppercase tracking-widest text-primary-700">TERSEDIA {{ $groomingSlotsLeft }} SLOT UNTUK TANGGAL INI</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Hotel Schedule --}}
                @if($serviceType === 'hotel')
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-ui.label>TANGGAL CHECK-IN</x-ui.label>
                            <div x-data x-init="
                                flatpickr($refs.checkinPicker, {
                                    dateFormat: 'Y-m-d', minDate: 'today', disableMobile: true,
                                    onChange: function(selectedDates, dateStr) { $wire.set('checkInDate', dateStr); }
                                })
                            ">
                                <x-ui.input x-ref="checkinPicker" type="text" placeholder="PILIH TANGGAL" class="cursor-pointer font-bold tracking-widest uppercase" readonly />
                            </div>
                            @error('checkInDate') <span class="mt-2 block text-xs font-bold text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <x-ui.label>TANGGAL CHECK-OUT</x-ui.label>
                            <div x-data x-init="
                                flatpickr($refs.checkoutPicker, {
                                    dateFormat: 'Y-m-d', minDate: 'today', disableMobile: true,
                                    onChange: function(selectedDates, dateStr) { $wire.set('checkOutDate', dateStr); }
                                })
                            ">
                                <x-ui.input x-ref="checkoutPicker" type="text" placeholder="PILIH TANGGAL" class="cursor-pointer font-bold tracking-widest uppercase" readonly />
                            </div>
                            @error('checkOutDate') <span class="mt-2 block text-xs font-bold text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($checkInDate && $checkOutDate)
                        <div class="pt-6 border-t border-slate-100">
                            <x-ui.label>PILIHAN KAMAR TERSEDIA</x-ui.label>
                            @if($this->availableRooms->isEmpty())
                                <div class="rounded-xl border border-red-200 bg-red-50 p-6 text-center shadow-sm">
                                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-700">TIDAK ADA KAMAR TERSEDIA UNTUK TANGGAL PILIHAN</p>
                                </div>
                            @else
                                <div class="grid gap-4 sm:grid-cols-2 mt-4">
                                    @foreach($this->availableRooms as $room)
                                        <label class="flex cursor-pointer items-center gap-4 rounded-xl border-2 p-5 transition-all {{ $selectedRoomId == $room->id ? 'border-primary-500 bg-primary-50' : 'border-slate-200 bg-white hover:border-primary-300' }}">
                                            <input type="radio" wire:model="selectedRoomId" value="{{ $room->id }}" class="sr-only">
                                            <div>
                                                <p class="text-sm font-black uppercase tracking-widest text-slate-900">KAMAR {{ $room->room_number }}</p>
                                                <p class="mt-1 text-xs font-bold tracking-wide text-slate-500">{{ strtoupper($room->type) }} — RP {{ number_format($room->price_per_night) }} / MLM</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                            @error('selectedRoomId') <span class="mt-2 block text-xs font-bold text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <div class="pt-6 border-t border-slate-100">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-6 text-center">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PILIH TANGGAL CHECK-IN & CHECK-OUT UNTUK MELIHAT KETERSEDIAAN KAMAR</p>
                            </div>
                        </div>
                    @endif
                @endif
                
                {{-- STEP 4: Submit --}}
                <div class="pt-8">
                    <x-ui.button type="submit" variant="primary" class="w-full"
                            :disabled="$serviceType === 'grooming' && $groomingSlotsLeft === 0">
                        KONFIRMASI RESERVASI
                    </x-ui.button>
                </div>
            </x-ui.card>
        </section>
        @endif
    </form>

    {{-- My Reservations Section --}}
    <section class="pt-16">
        <div class="mb-8 flex items-center justify-between">
            <h2 class="text-2xl font-black tracking-tight text-slate-900">Riwayat Reservasi.</h2>
        </div>
        
        @if($this->myReservations->isEmpty())
            <x-ui.card class="py-12 text-center">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">BELUM ADA DATA RESERVASI</p>
            </x-ui.card>
        @else
            <div class="space-y-4">
                @foreach($this->myReservations as $reservation)
                    <x-ui.card class="!p-0">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between p-6 gap-4">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-primary-600 mb-1">
                                    {{ $reservation->service_type }}
                                </p>
                                <p class="text-lg font-bold text-slate-900">{{ strtoupper($reservation->pet->name ?? '-') }}</p>
                                <p class="text-sm font-medium text-slate-500 mt-1">
                                    @if($reservation->service_type === 'grooming')
                                        {{ \Carbon\Carbon::parse($reservation->scheduled_date)->translatedFormat('d M Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($reservation->check_in_at)->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse($reservation->check_out_at)->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            </div>
                            <div class="text-left sm:text-right">
                                <span class="inline-block rounded-full px-4 py-1.5 text-[10px] font-black uppercase tracking-widest
                                    {{ $reservation->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' :
                                       ($reservation->status === 'pending' ? 'bg-amber-100 text-amber-800' :
                                       ($reservation->status === 'completed' ? 'bg-primary-100 text-primary-800' : 'bg-red-100 text-red-800')) }}">
                                    {{ $reservation->status }}
                                </span>
                            </div>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    </section>
</div>
