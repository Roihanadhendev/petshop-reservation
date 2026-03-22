<div>
    <x-slot name="title">Daftar Reservasi Layanan</x-slot>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-3xl font-black tracking-tight text-slate-900">Daftar Reservasi.</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Manajemen jadwal grooming dan akomodasi pethotel pelanggan.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('booking.grooming') }}" wire:navigate class="w-full sm:w-auto text-center rounded-xl bg-slate-50 border border-slate-200 px-6 py-4 text-xs font-black tracking-widest text-slate-700 transition-colors hover:bg-slate-100 hover:text-slate-900 uppercase">
                BUAT GROOMING
            </a>
            <x-ui.button tag="a" href="{{ route('booking.hotel') }}" wire:navigate variant="primary" class="w-full sm:w-auto text-center">
                BUAT PETHOTEL
            </x-ui.button>
        </div>
    </div>

    {{-- Filters --}}
    <x-ui.card class="mb-8 !p-4 bg-white border border-slate-200">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">PENCARIAN (PELANGGAN / HEWAN)</p>
                <x-ui.input wire:model.live.debounce.300ms="search" type="text" placeholder="KETIK PENCARIAN..." class="w-full text-sm font-bold tracking-widest uppercase" />
            </div>
            <div class="sm:w-48">
                <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIPE LAYANAN</p>
                <x-ui.input tag="select" wire:model.live="filterType" class="w-full text-sm font-bold tracking-widest uppercase">
                    <option value="">SEMUA LAYANAN</option>
                    <option value="grooming">GROOMING</option>
                    <option value="hotel">HOTEL</option>
                </x-ui.input>
            </div>
            <div class="sm:w-48">
                <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">STATUS RESERVASI</p>
                <x-ui.input tag="select" wire:model.live="filterStatus" class="w-full text-sm font-bold tracking-widest uppercase">
                    <option value="">SEMUA STATUS</option>
                    <option value="pending">MENUNGGU</option>
                    <option value="confirmed">TERKONFIRMASI</option>
                    <option value="completed">SELESAI</option>
                    <option value="cancelled">DIBATALKAN</option>
                </x-ui.input>
            </div>
        </div>
    </x-ui.card>

    {{-- Table --}}
    <x-ui.card class="!p-0 overflow-hidden border border-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">DETAIL PELANGGAN & HEWAN</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">INFORMASI LAYANAN</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">STATUS PELAKSANAAN</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 bg-white">
                    @forelse($reservations as $res)
                        <tr class="transition-colors hover:bg-slate-50 group">
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors uppercase tracking-widest">{{ $res->customer->name }}</p>
                                <p class="text-[10px] font-bold tracking-widest text-slate-500 mt-1 uppercase">HEWAN: {{ $res->pet->name }} <span class="text-slate-400">[{{ $res->pet->species }}]</span></p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5">
                                <span class="inline-flex rounded border py-1 px-2 mb-2 text-[10px] font-black uppercase tracking-[0.2em] {{ $res->service_type === 'grooming' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">
                                    {{ $res->service_type }}
                                </span>
                                <div class="text-xs font-bold tracking-widest text-slate-500 uppercase">
                                    @if($res->service_type === 'grooming')
                                        TANGGAL: <span class="text-slate-800">{{ $res->scheduled_date->format('d M Y') }}</span>
                                    @else
                                        KAMAR: <span class="text-slate-800">{{ $res->room->room_number ?? 'BELUM DIALOKASIKAN' }}</span> <br>
                                        <span class="text-[10px] mt-1 block">{{ $res->check_in_at->format('d M') }} S/D {{ $res->check_out_at->format('d M Y') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-center">
                                @php
                                    $statusClasses = [
                                        'pending' => 'border-slate-200 bg-slate-100 text-slate-700',
                                        'confirmed' => 'border-primary-200 bg-primary-50 text-primary-700',
                                        'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                        'cancelled' => 'border-red-200 bg-red-50 text-red-700',
                                    ];
                                @endphp
                                <span class="inline-flex py-1 px-3 rounded border text-[10px] font-black uppercase tracking-[0.2em] {{ $statusClasses[$res->status] }}">
                                    {{ $res->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3 flex-wrap">
                                    @if($res->status === 'pending')
                                        <button wire:click="updateStatus({{ $res->id }}, 'confirmed')" class="rounded border border-amber-200 bg-amber-50 px-3 py-1.5 text-[9px] font-black uppercase tracking-[0.2em] text-amber-700 hover:bg-amber-100 transition-colors" title="Confirm Reservation">
                                            [✓] KONFIRMASI
                                        </button>
                                    @endif
                                    @if($res->status === 'confirmed')
                                        <button wire:click="updateStatus({{ $res->id }}, 'completed')" class="rounded border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[9px] font-black uppercase tracking-[0.2em] text-emerald-700 hover:bg-emerald-100 transition-colors" title="Mark as Completed">
                                            [+] SELESAI
                                        </button>
                                    @endif
                                    @if(in_array($res->status, ['pending', 'confirmed']))
                                        <button wire:click="updateStatus({{ $res->id }}, 'cancelled')" wire:confirm="Data reservasi ini akan dibatalkan secara permanen. Lanjutkan?" class="rounded border border-red-200 bg-red-50 px-3 py-1.5 text-[9px] font-black uppercase tracking-[0.2em] text-red-700 hover:bg-red-100 transition-colors" title="Cancel Reservation">
                                            [X] BATALKAN
                                        </button>
                                    @endif

                                    @if($res->status === 'completed')
                                        <button wire:click="processPayment({{ $res->id }})" class="rounded border border-primary-600 bg-primary-600 px-3 py-1.5 text-[9px] font-black uppercase tracking-[0.2em] text-white shadow-sm hover:bg-primary-700 transition-colors">
                                            PROSES PEMBAYARAN DI POS
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center text-sm text-gray-500">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA DATA RESERVASI YANG DITEMUKAN</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reservations->hasPages())
            <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">
                {{ $reservations->links() }}
            </div>
        @endif
    </x-ui.card>
</div>
