@extends('layouts.app')

@section('title', 'Beranda | arcade 11 rpl')

@section('content')
@php $hero = $unggulan->first(); @endphp

<div class="max-w-[1440px] mx-auto px-6 lg:px-20">

    {{-- Gim unggulan --}}
    <section class="pt-10">
        <div class="flex justify-between text-xs">
            <p class="font-semibold text-[#d3f86a]">Dusat go internasional?!??</p>
            <p class="text-[#a0a6af]">By RPL for RPL</p>
        </div>

        @if ($hero)
            <div class="relative mt-5 min-h-[436px] rounded-2xl overflow-hidden border border-[#2b3038] bg-[#15181d]">
                @if ($hero->gambar_cover)
                    <img src="{{ asset('storage/' . $hero->gambar_cover) }}" alt=""
                         class="absolute inset-y-0 right-0 h-full w-full md:w-2/3 object-cover">
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-[#0c0e11] via-[#0c0e11]/70 to-transparent"></div>

                <div class="relative p-8 md:p-12 max-w-[680px]">
                    <span class="inline-block bg-[#d3f86a] text-[#0c0e11] text-xs font-semibold px-2.5 py-1.5 rounded">GIM UNGGULAN</span>
                    <h1 class="font-['Space_Grotesk'] text-5xl md:text-7xl font-bold mt-6 leading-tight">{{ $hero->judul }}</h1>
                    <p class="text-lg mt-6 max-w-md">{{ $hero->tagline }}</p>
                    <p class="text-xs mt-5">
                        <span class="text-[#d3f86a] font-semibold">{{ $hero->categories->pluck('nama_kategori')->join(' • ') }}</span>
                        <span class="text-[#a0a6af]"> &nbsp;/&nbsp; {{ $hero->nama_kelompok }}</span>
                    </p>
                    <a href="{{ route('game.show', $hero) }}"
                       class="inline-flex mt-6 bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg px-5 py-3.5">
                        Mainkan sekarang →
                    </a>
                </div>
            </div>
        @endif
    </section>

    {{-- Pilihan dari kelas kita --}}
    <section class="mt-16">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="font-['Space_Grotesk'] text-3xl font-bold">Pilihan dari kelas kita</h2>
                <p class="text-sm text-[#a0a6af] mt-2">Beda ide, beda tantangan. Sama-sama bikin nagih.</p>
            </div>
            <a href="{{ route('katalog') }}" class="text-sm font-semibold text-[#d3f86a]">Lihat semua gim →</a>
        </div>

        <div class="grid gap-6 mt-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($unggulan as $g)
                @include('partials.game-card', ['g' => $g])
            @endforeach
        </div>
    </section>

    {{-- Tentang kelas --}}
    <section id="tentang" class="mt-14 mb-14 bg-[#dde5cb] text-[#0c0e11] rounded-2xl px-10 py-12 grid gap-10 md:grid-cols-[470px_1fr]">
        <div>
            <p class="text-[11px] font-semibold tracking-wide">PLAYER DI BALIK LAYAR</p>
            <h2 class="font-['Space_Grotesk'] text-4xl font-bold leading-tight mt-3">Bukan cuma main.<br>Kami juga bikin.</h2>
            <p class="text-sm font-semibold mt-6">Kenalan dengan kelas XI RPL</p>
        </div>
        <div>
            <p class="leading-relaxed">
                Kami kelas XI Rekayasa Perangkat Lunak. Di sini, ide berubah jadi gim lewat kreativitas,
                logika, dan kerja sama. Inilah ruang pamer kecil untuk petualangan besar yang kami buat bareng.
            </p>
            <div class="flex gap-12 mt-6">
                <div>
                    <p class="font-['Space_Grotesk'] text-4xl font-bold">{{ str_pad($totalGim, 2, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-sm">Gim orisinal</p>
                </div>
                <div>
                    <p class="font-['Space_Grotesk'] text-4xl font-bold">∞</p>
                    <p class="text-sm">Ide berikutnya</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection