@extends('layouts.app')

@section('title', 'Login | arcade 11 rpl')

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-20 py-12 lg:py-[76px] grid items-center gap-10 lg:grid-cols-[640px_560px] lg:justify-between">

    {{-- Kartu cerita (kiri) --}}
    <div class="hidden lg:block rounded-2xl overflow-hidden">
        <div class="h-[380px] bg-[#0b0a1a]">
            {{-- Ekspor frame "Pixel-art Orbit Rush" dari Figma ke public/images/login-hero.png --}}
            <img src="{{ asset('images/login-hero.png') }}" alt="" class="w-full h-full object-cover" onerror="this.remove()">
        </div>
        <div class="bg-[#dde5cb] text-[#0c0e11] p-9">
            <p class="text-[11px] font-semibold tracking-wide">PLAYER 01, READY?</p>
            <h2 class="font-['Space_Grotesk'] text-[40px] leading-[48px] font-bold mt-4">Balik lagi.<br>Lanjutkan keseruan.</h2>
            <p class="mt-5 max-w-[540px]">Satu kelas, banyak ide. Masuk dan jadi bagian dari ruang kecil untuk karya-karya besar.</p>
            <div class="flex gap-5 text-sm mt-4">
                <span class="font-semibold">XI RPL</span>
                <span>Belajar. Berkolaborasi. Bikin seru.</span>
            </div>
        </div>
    </div>

    {{-- Form login (kanan) --}}
    <div class="w-full lg:px-12">
        <p class="text-[11px] font-semibold tracking-wide text-[#d3f86a]">WELCOME BACK</p>
        <h1 class="font-['Space_Grotesk'] text-4xl font-bold mt-3">Selamat datang lagi.</h1>
        <p class="text-[#a0a6af] mt-4">Masuk ke akun arcade 11 rpl kamu.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-7">
            @csrf

            <div class="space-y-5">
                <div>
                    <label for="email" class="block text-sm font-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required autofocus autocomplete="email"
                           class="mt-2 w-full h-[54px] bg-[#15181d] border {{ $errors->has('email') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
                    @error('email')
                        <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold">Kata sandi</label>
                    <div class="relative mt-2">
                        <input id="password" type="password" name="password"
                               placeholder="Masukkan kata sandi" required autocomplete="current-password"
                               class="w-full h-[54px] bg-[#15181d] border {{ $errors->has('password') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg pl-4 pr-20 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
                        <button type="button" id="toggle-password"
                                class="absolute inset-y-0 right-4 text-xs font-semibold text-[#a0a6af] hover:text-[#d3f86a]">Lihat</button>
                    </div>
                    @error('password')
                        <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit"
                    class="mt-8 w-full h-[54px] bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">
                Login →
            </button>

            <p class="text-center text-sm text-[#a0a6af] mt-4">
                Belum punya akun?
                <a href="{{ url('/register') }}" class="font-semibold text-[#d3f86a]">Registrasi</a>
            </p>
        </form>

        <p class="text-xs text-[#a0a6af] mt-6">Gim di katalog tetap bisa dimainkan tanpa login.</p>
    </div>
</div>

<script>
    const tombol = document.getElementById('toggle-password');
    const isian = document.getElementById('password');
    tombol.addEventListener('click', () => {
        const tampil = isian.type === 'password';
        isian.type = tampil ? 'text' : 'password';
        tombol.textContent = tampil ? 'Sembunyi' : 'Lihat';
    });
</script>
@endsection