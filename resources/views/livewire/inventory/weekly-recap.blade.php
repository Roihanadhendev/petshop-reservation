<div>
    <x-slot name="title">Rekapitulasi Stok</x-slot>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-3xl font-black tracking-tight text-slate-900">Rekapitulasi Stok.</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Analisis pergerakan produk, barang masuk, barang keluar, dan opname stok akhir.</p>
        </div>
        
        <div class="w-full sm:w-80">
            <p class="mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">RENTANG TANGGAL (PERIODE)</p>
            <!-- Note: using Alpine to initialize flatpickr in range mode -->
            <x-ui.input 
                x-data 
                x-init="flatpickr($el, {mode: 'range', dateFormat: 'Y-m-d', defaultDate: [$wire.startDate, $wire.endDate]})" 
                wire:model.live="weekRange"
                type="text" 
                class="w-full text-center font-black tracking-widest text-slate-900" 
                placeholder="PILIH TANGGAL" />
        </div>
    </div>

    {{-- Report Table --}}
    <x-ui.card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">INFORMASI PRODUK</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">STOK AWAL</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600">MASUK (IN)</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-orange-600">KELUAR (OUT)</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">STOK AKHIR</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">STATUS OPNAME</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 bg-white">
                    @forelse($reportData as $row)
                        <tr class="transition-colors hover:bg-slate-50 group">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="text-sm font-black text-slate-900 group-hover:text-primary-600 transition-colors uppercase">{{ $row['name'] }}</div>
                                <div class="mt-1 text-[10px] font-bold tracking-widest text-slate-400 uppercase">SKU: {{ $row['sku'] }} &bull; {{ $row['category'] }}</div>
                            </td>
                            <td class="px-6 py-5 text-center whitespace-nowrap">
                                <span class="text-xs font-black text-slate-900 bg-slate-100 px-3 py-1 rounded">{{ $row['opening_stock'] }}</span>
                            </td>
                            <td class="px-6 py-5 text-center whitespace-nowrap">
                                <span class="text-xs font-black text-emerald-600">+{{ $row['total_in'] }}</span>
                            </td>
                            <td class="px-6 py-5 text-center whitespace-nowrap">
                                <span class="text-xs font-black text-orange-600">-{{ $row['total_out'] }}</span>
                            </td>
                            <td class="px-6 py-5 text-center whitespace-nowrap">
                                <span class="text-xs font-black text-primary-700 bg-primary-50 px-3 py-1 rounded">{{ $row['closing_stock'] }}</span>
                            </td>
                            <td class="px-6 py-5 text-center whitespace-nowrap">
                                @if($row['is_balanced'])
                                    <span class="inline-flex py-1 px-2 rounded border border-emerald-200 bg-emerald-50 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-700">
                                        SEIMBANG
                                    </span>
                                @else
                                    <span class="inline-flex py-1 px-2 rounded border border-red-200 bg-red-50 text-[10px] font-black uppercase tracking-[0.2em] text-red-700">
                                        TERDAPAT SELISIH
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">TIDAK ADA REKAMAN DATA UNTUK PERIODE INI</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</div>
