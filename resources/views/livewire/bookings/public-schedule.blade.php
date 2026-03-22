<div>
    <x-slot name="title">Jadwal Layanan Publik</x-slot>

    <div class="mx-auto max-w-4xl">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tight text-slate-900">Jadwal Layanan.</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Pantau jadwal reservasi grooming dan akomodasi pethotel.</p>
            </div>
            
            <div class="flex items-center gap-2 rounded-2xl bg-white p-2 shadow-sm border border-slate-200">
                <button wire:click="previousDay" class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-50 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors font-black text-xs tracking-widest">
                    [<]
                </button>
                <div class="flex w-48 flex-col items-center justify-center border-x border-slate-100 px-4 py-1">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">{{ date('l', strtotime($viewDate)) }}</span>
                    <span class="text-sm font-black tracking-widest text-slate-900 mt-1">{{ date('d M Y', strtotime($viewDate)) }}</span>
                </div>
                <button wire:click="nextDay" class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-50 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors font-black text-xs tracking-widest">
                    [>]
                </button>
            </div>
        </div>

        <x-ui.card class="!p-0 border-slate-200 overflow-hidden">
            @if($this->reservations->isEmpty())
                <div class="flex flex-col items-center justify-center py-24 text-center bg-slate-50">
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-900 mb-2">TIDAK ADA JADWAL HARI INI</p>
                    <p class="text-[10px] font-bold tracking-widest text-slate-500 uppercase">BELUM ADA RESERVASI YANG DIJADWALKAN PADA TANGGAL INI.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($this->reservations as $res)
                        <div class="flex items-center gap-6 p-6 transition-colors hover:bg-slate-50 group">
                            {{-- Service Type Tipography instead of Icon --}}
                            <div class="flex-shrink-0">
                                @if($res->service_type === 'grooming')
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-primary-50 border border-primary-200 text-primary-600">
                                        <span class="text-sm font-black tracking-widest">GRM</span>
                                    </div>
                                @else
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-50 border border-amber-200 text-amber-600">
                                        <span class="text-sm font-black tracking-widest">HTL</span>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- Details --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2 pb-2 border-b border-slate-100">
                                    <p class="truncate text-xl font-black text-slate-900 tracking-tight uppercase group-hover:text-primary-600 transition-colors">
                                        {{ $res->pet->name }}
                                        <span class="ml-2 text-[10px] font-bold tracking-widest text-slate-400">[{{ $res->pet->species }}]</span>
                                    </p>
                                    <div class="mt-2 sm:mt-0">
                                        <span class="inline-flex rounded border border-slate-200 bg-slate-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-slate-700">
                                            {{ $res->service_type }}
                                        </span>
                                    </div>
                                </div>
                                <div class="text-[10px] font-bold tracking-widest text-slate-500 uppercase">
                                    @if($res->service_type === 'grooming')
                                        WAKTU ANTAR: <span class="text-slate-900">{{ date('d M Y', strtotime($res->scheduled_date)) }}</span>
                                    @else
                                        MENGINAP: <span class="text-slate-900">{{ date('d M', strtotime($res->check_in_at)) }} - {{ date('d M Y', strtotime($res->check_out_at)) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
        
        <div class="mt-6 flex justify-center">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 bg-white border border-slate-200 px-4 py-2 rounded-lg text-center shadow-sm">
                * DEMI PRIVASI DAN KEAMANAN, DATA PEMILIK HEWAN DISAMARKAN DARI PUBLIK.
            </p>
        </div>
    </div>
</div>
