<x-layouts.auth :title="__('Masuk')">
    <div class="flex min-h-screen flex-col items-center justify-center p-6 sm:p-12">
        
        {{-- Logo Teks --}}
        <div class="mb-12 text-center">
            <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter text-slate-900 transition-colors hover:text-primary-600">
                PET<span class="text-primary-500">SHOP</span>
            </a>
        </div>

        {{-- Panel Login --}}
        <x-ui.card class="w-full max-w-md p-8 sm:p-10">
            <div class="mb-10">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Selamat Datang</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Masukkan kredensial Anda untuk melanjutkan ke sistem.</p>
            </div>

            @if (session('status'))
                <div class="mb-8 rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-8 rounded-xl bg-red-50 p-4 text-sm font-semibold text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-8">
                @csrf

                {{-- Email --}}
                <div>
                    <x-ui.label for="email">Alamat Email</x-ui.label>
                    <x-ui.input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com" />
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <div class="mb-2 flex items-center justify-between">
                        <x-ui.label for="password" class="!mb-0">Kata Sandi</x-ui.label>
                        <div class="flex items-center gap-4">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" tabindex="-1" class="text-[10px] font-bold tracking-widest uppercase text-slate-400 hover:text-primary-600 transition-colors">LUPA SANDI?</a>
                            @endif
                            <button type="button" tabindex="-1" @click="show = !show" class="text-[10px] font-bold tracking-widest uppercase text-slate-400 hover:text-primary-600 transition-colors" x-text="show ? 'SEMBUNYIKAN' : 'TAMPILKAN'">TAMPILKAN</button>
                        </div>
                    </div>
                    <x-ui.input id="password" name="password" x-bind:type="show ? 'text' : 'password'" type="password" required autocomplete="current-password" placeholder="••••••••" />
                </div>

                {{-- Remember --}}
                <label class="flex items-center gap-3 cursor-pointer group">
                    <div class="relative flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="peer h-5 w-5 cursor-pointer appearance-none rounded-md border border-slate-300 transition-all checked:border-primary-600 checked:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20" {{ old('remember') ? 'checked' : '' }}>
                        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none opacity-0 peer-checked:opacity-100">
                            <div class="h-2.5 w-2.5 rounded-sm bg-white"></div>
                        </div>
                    </div>
                    <span class="text-sm font-medium text-slate-600 group-hover:text-slate-900 transition-colors">Ingat Sesi Saya</span>
                </label>

                {{-- Actions --}}
                <div class="pt-4 space-y-4">
                    <x-ui.button type="submit" variant="primary" class="w-full">MASUK</x-ui.button>
                    
                    @if (Route::has('register'))
                        <div class="text-center text-sm text-slate-500 mt-6">
                            Belum memiliki akun? 
                            <a href="{{ route('register') }}" wire:navigate class="font-bold text-primary-600 hover:text-primary-700 transition-colors">Daftar Sekarang</a>
                        </div>
                    @endif
                </div>
            </form>
        </x-ui.card>
        
        <div class="mt-12 text-center text-[10px] font-bold tracking-widest uppercase text-slate-400">
            © {{ date('Y') }} PETSHOP INTERACTIVE
        </div>
    </div>
</x-layouts.auth>
