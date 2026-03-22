<x-layouts.auth :title="__('Daftar')">
    <div class="flex min-h-screen flex-col items-center justify-center p-6 sm:p-12">
        
        {{-- Logo Teks --}}
        <div class="mb-12 text-center">
            <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter text-slate-900 transition-colors hover:text-primary-600">
                PET<span class="text-primary-500">SHOP</span>
            </a>
        </div>

        {{-- Panel Register --}}
        <x-ui.card class="w-full max-w-md p-8 sm:p-10">
            <div class="mb-10 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Buat Akun Baru</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Pendaftaran cepat untuk booking dan pemesanan.</p>
            </div>

            @if ($errors->any())
                <div class="mb-8 rounded-xl bg-red-50 p-4 text-sm font-semibold text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
                @csrf

                {{-- Name --}}
                <div>
                    <x-ui.label for="name">Nama Lengkap</x-ui.label>
                    <x-ui.input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" />
                </div>

                {{-- Email --}}
                <div>
                    <x-ui.label for="email">Alamat Email</x-ui.label>
                    <x-ui.input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" />
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <div class="mb-2 flex items-center justify-between">
                        <x-ui.label for="password" class="!mb-0">Kata Sandi</x-ui.label>
                        <button type="button" tabindex="-1" @click="show = !show" class="text-[10px] font-bold tracking-widest uppercase text-slate-400 hover:text-primary-600 transition-colors" x-text="show ? 'SEMBUNYIKAN' : 'TAMPILKAN'">TAMPILKAN</button>
                    </div>
                    <x-ui.input id="password" name="password" x-bind:type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                </div>

                {{-- Confirm Password --}}
                <div>
                    <x-ui.label for="password_confirmation">Konfirmasi Sandi</x-ui.label>
                    <x-ui.input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ketik ulang sandi" />
                </div>

                {{-- Actions --}}
                <div class="pt-6 space-y-4">
                    <x-ui.button type="submit" variant="primary" class="w-full">DAFTAR SEKARANG</x-ui.button>
                    
                    <div class="text-center text-sm text-slate-500 mt-6 border-t border-slate-100 pt-6">
                        Sudah terdaftar? 
                        <a href="{{ route('login') }}" wire:navigate class="font-bold text-primary-600 hover:text-primary-700 transition-colors">Masuk ke Akun</a>
                    </div>
                </div>
            </form>
        </x-ui.card>
        
        <div class="mt-12 text-center text-[10px] font-bold tracking-widest uppercase text-slate-400">
            © {{ date('Y') }} PETSHOP INTERACTIVE
        </div>
    </div>
</x-layouts.auth>
