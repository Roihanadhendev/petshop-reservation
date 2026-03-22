<div class="min-h-screen bg-slate-50">
    {{-- Navbar --}}
    <nav class="fixed top-0 z-50 w-full border-b border-slate-200 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-8">
            <a href="/" class="text-2xl font-black tracking-tighter text-slate-900 transition-colors hover:text-primary-600">
                PET<span class="text-primary-500">SHOP</span>
            </a>
            <div class="flex items-center gap-4">
                @auth
                    @php $role = auth()->user()->role; @endphp
                    <a href="{{ $role === 'pelanggan' ? route('customer.booking') : ($role === 'owner' ? route('dashboard') : route('pos.index')) }}"
                       class="text-[10px] font-bold uppercase tracking-widest text-primary-600 hover:text-primary-800 transition-colors">
                        Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-[10px] font-bold uppercase tracking-widest text-slate-500 transition-colors hover:text-slate-900">MASUK</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-full bg-slate-900 px-5 py-2 text-[10px] font-bold uppercase tracking-widest text-white transition-transform hover:bg-slate-800 active:scale-95">DAFTAR</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-24 md:pt-48 md:pb-32 bg-white">
        <div class="mx-auto max-w-screen-xl px-6 text-center">
            <h1 class="mx-auto max-w-4xl text-5xl font-black tracking-tight text-slate-900 sm:text-6xl md:text-7xl lg:text-8xl">
                Solusi Perawatan <br class="hidden sm:block"/>
                <span class="text-primary-600">Terbaik Untuk Hewan.</span>
            </h1>
            <p class="mx-auto mt-8 max-w-2xl text-lg font-medium leading-relaxed text-slate-500 md:text-xl">
                Layanan grooming profesional, penginapan eksklusif bersuhu terjaga, serta kebutuhan nutrisi harian untuk menjaga kesehatan dan kebahagiaan sahabat peliharaan Anda.
            </p>
            <div class="mt-12 flex flex-col items-center justify-center gap-4 sm:flex-row">
                @auth
                    <x-ui.button variant="primary" onclick="window.location.href='{{ auth()->user()->role === 'pelanggan' ? route('customer.booking') : route('booking.grooming') }}'">RESERVASI SEKARANG</x-ui.button>
                @else
                    <x-ui.button variant="primary" onclick="window.location.href='{{ route('register') }}'">BERGABUNG SEKARANG</x-ui.button>
                @endauth
                <x-ui.button variant="secondary" onclick="document.getElementById('services').scrollIntoView({behavior: 'smooth'})">PELAJARI LAYANAN</x-ui.button>
            </div>
        </div>
    </section>

    {{-- Services Section --}}
    <section id="services" class="py-24 bg-slate-50">
        <div class="mx-auto max-w-screen-xl px-6 lg:px-8">
            <div class="mb-16">
                <span class="mb-4 block text-[10px] font-black uppercase tracking-[0.2em] text-primary-600">IKHTISAR LAYANAN</span>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 md:text-4xl lg:text-5xl">Standar Premium <br/>Untuk Pet Kesayangan Anda.</h2>
            </div>
            
            <div class="grid gap-8 md:grid-cols-3">
                {{-- Grooming --}}
                <x-ui.card class="flex flex-col justify-between">
                    <div>
                        <div class="mb-8 font-black text-6xl tracking-tighter text-slate-100">01</div>
                        <h3 class="mb-4 text-2xl font-bold text-slate-900">Perawatan Mandi & Styling.</h3>
                        <p class="text-base leading-relaxed text-slate-500">Mandi menyeluruh, pemotongan kuku presisi, pembersihan telinga, dan tata bulu eksklusif. Dibatasi 5 hewan per hari untuk menjamin ketelitian tinggi.</p>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-900">Mulai RP 150.000 / SESI</span>
                    </div>
                </x-ui.card>

                {{-- Hotel --}}
                <x-ui.card class="flex flex-col justify-between">
                    <div>
                        <div class="mb-8 font-black text-6xl tracking-tighter text-slate-100">02</div>
                        <h3 class="mb-4 text-2xl font-bold text-slate-900">Penginapan & Pengawasan.</h3>
                        <p class="text-base leading-relaxed text-slate-500">Suite penginapan bersuhu stabil dengan sterilisasi harian dan pengawasan staf ahli 24/7. Tersedia suite tipe Small, Medium, hingga Large.</p>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-900">Mulai RP 75.000 / MALAM</span>
                    </div>
                </x-ui.card>

                {{-- Pet Shop --}}
                <x-ui.card class="flex flex-col justify-between">
                    <div>
                        <div class="mb-8 font-black text-6xl tracking-tighter text-slate-100">03</div>
                        <h3 class="mb-4 text-2xl font-bold text-slate-900">Nutrisi & Kebutuhan.</h3>
                        <p class="text-base leading-relaxed text-slate-500">Kurasi pakan premium, suplemen kesehatan, perlengkapan esensial, dan aksesoris harian dari lini produk internasional terpercaya.</p>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-900">Katalog Online</span>
                    </div>
                </x-ui.card>
            </div>
        </div>
    </section>

    {{-- Real-time Schedule Widget --}}
    <section class="py-24 bg-white border-y border-slate-200">
        <div class="mx-auto max-w-screen-xl px-6 lg:px-8 flex flex-col md:flex-row md:items-center justify-between gap-12">
            
            <div class="md:w-1/2">
                <span class="mb-4 block text-[10px] font-black uppercase tracking-[0.2em] text-primary-600">WAKTU AKTUAL</span>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 md:text-5xl mb-6">Kapasitas Hari Ini.</h2>
                <p class="text-lg leading-relaxed text-slate-500">Kami membatasi sesi demi kualitas. Silakan periksa ketersediaan jadwal perawatan sebelum melakukan reservasi ke sistem kami.</p>
            </div>
            
            <div class="md:w-1/2 w-full">
                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-8 md:p-10 shadow-soft">
                    <div class="mb-8 flex items-end justify-between border-b border-slate-100 pb-6">
                        <div>
                            <p class="mb-1 text-[10px] font-black uppercase tracking-widest text-slate-500">SESI PERAWATAN</p>
                            <h3 class="text-2xl font-bold text-slate-900">{{ now()->translatedFormat('d M Y') }}</h3>
                        </div>
                        <div class="text-right">
                            <span class="text-4xl font-black text-primary-600">{{ $groomingSlotsToday }}</span>
                            <span class="text-xl font-bold text-slate-400">/{{ $maxGroomingSlots }}</span>
                        </div>
                    </div>
                    
                    {{-- Typography Progress Indicator --}}
                    @php $pct = ($groomingSlotsToday / $maxGroomingSlots) * 100; @endphp
                    <div class="mb-4 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full transition-all duration-1000 ease-out {{ $pct >= 100 ? 'bg-red-500' : 'bg-primary-600' }}" style="width: {{ min($pct, 100) }}%"></div>
                    </div>
                    
                    <p class="text-sm font-semibold tracking-wide {{ $groomingSlotsToday >= $maxGroomingSlots ? 'text-red-600' : 'text-slate-500' }}">
                        @if($groomingSlotsToday >= $maxGroomingSlots)
                            KAPASITAS PENUH (0 SLOT TERSEDIA)
                        @else
                            TERSEDIA {{ $maxGroomingSlots - $groomingSlotsToday }} SLOT PADA HARI INI
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-50 py-16 text-center">
        <div class="mx-auto max-w-7xl px-6">
            <h2 class="text-2xl font-black tracking-tighter text-slate-300">PETSHOP</h2>
            <div class="mt-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                © {{ date('Y') }} PETSHOP POS PALEMBANG. <br class="md:hidden"/>
                ENGINEERED WITH LARAVEL.
            </div>
        </div>
    </footer>
</div>
