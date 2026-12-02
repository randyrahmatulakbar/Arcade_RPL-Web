@extends('layouts.app')

@section('title', 'Registrasi | arcade 11 rpl')

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-20 py-12 lg:py-[76px] grid items-center gap-10 lg:grid-cols-[640px_560px] lg:justify-between">

    {{-- Kartu cerita (kiri) --}}
    <div class="hidden lg:block rounded-2xl overflow-hidden">
        <div class="h-[380px] bg-[#1a1830]">
            {{-- Ekspor frame "Pixel-art Neon Drift" dari Figma ke public/images/register-hero.png --}}
            <img src="{{ asset('images/register-hero.png') }}" alt="" class="w-full h-full object-cover" onerror="this.remove()">
        </div>
        <div class="bg-[#dde5cb] text-[#0c0e11] p-9">
            <p class="text-[11px] font-semibold tracking-wide">NEW PLAYER UNLOCKED</p>
            <h2 class="font-['Space_Grotesk'] text-[40px] leading-[48px] font-bold mt-4">Dari kelas kita,<br>untuk semua.</h2>
            <p class="mt-5 max-w-[540px]">Setiap gim punya cerita. Setiap karya dimulai dari satu ide. Yuk, jadi bagian dari keseruannya.</p>
            <div class="flex gap-5 text-sm mt-4">
                <span class="font-semibold">XI RPL</span>
                <span>Belajar. Berkolaborasi. Bikin seru.</span>
            </div>
        </div>
    </div>

    {{-- Form registrasi (kanan) --}}
    <div class="w-full lg:px-12">
        <p class="text-[11px] font-semibold tracking-wide text-[#d3f86a]">JOIN THE ARCADE</p>
        <h1 class="font-['Space_Grotesk'] text-4xl font-bold mt-3">Mulai petualanganmu.</h1>
        <p class="text-[#a0a6af] mt-4">Buat akun baru di arcade 11 rpl.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-7">
            @csrf

            <div class="space-y-5">
                <div>
                    <label for="nama" class="block text-sm font-semibold">Nama lengkap</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}"
                           placeholder="Nama lengkap kamu" required autofocus autocomplete="name"
                           class="mt-2 w-full h-[54px] bg-[#15181d] border {{ $errors->has('nama') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
                    @error('nama')
                        <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required autocomplete="email"
                           class="mt-2 w-full h-[54px] bg-[#15181d] border {{ $errors->has('email') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
                    @error('email')
                        <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold">Kata sandi</label>
                    <div class="relative mt-2">
                        <input id="password" type="password" name="password"
                               placeholder="Buat kata sandi" required autocomplete="new-password"
                               class="w-full h-[54px] bg-[#15181d] border {{ $errors->has('password') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg pl-4 pr-20 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
                        <button type="button" data-toggle-password="password"
                                class="absolute inset-y-0 right-4 text-xs font-semibold text-[#a0a6af] hover:text-[#d3f86a]">Lihat</button>
                    </div>
                    @error('password')
                        <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                    @else
                        <p class="text-xs text-[#a0a6af] mt-2">Gunakan minimal 8 karakter.</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold">Konfirmasi kata sandi</label>
                    <div class="relative mt-2">
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Ulangi kata sandi" required autocomplete="new-password"
                               class="w-full h-[54px] bg-[#15181d] border border-[#2b3038] rounded-lg pl-4 pr-20 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
                        <button type="button" data-toggle-password="password_confirmation"
                                class="absolute inset-y-0 right-4 text-xs font-semibold text-[#a0a6af] hover:text-[#d3f86a]">Lihat</button>
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="mt-8 w-full h-[54px] bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">
                Buat akun →
            </button>

            <p class="text-center text-sm text-[#a0a6af] mt-4">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#d3f86a]">Login</a>
            </p>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle-password]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const isian = document.getElementById(tombol.dataset.togglePassword);
            const tampil = isian.type === 'password';
            isian.type = tampil ? 'text' : 'password';
            tombol.textContent = tampil ? 'Sembunyi' : 'Lihat';
        });
    });
</script>
@endsection