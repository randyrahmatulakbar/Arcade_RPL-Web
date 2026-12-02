@extends('layouts.app')

@section('title', $game->judul.' | arcade 11 rpl')

@section('content')
@php
    $paragraf = preg_split('/\R{2,}/', trim($game->deskripsi));
    $cover = $game->gambar_cover ? asset('storage/'.$game->gambar_cover) : asset('images/placeholder.png');
    $bisaMain = $game->status !== 'segera' && $game->link_itch;
@endphp

<div class="max-w-[1440px] mx-auto px-6 lg:px-20 pt-10 pb-24">

    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-3 text-xs text-[#a0a6af]">
        <a href="{{ route('katalog') }}" class="hover:text-[#d3f86a]">← Kembali ke katalog</a>
        <span>/</span>
        <a href="{{ route('katalog', ['kategori' => $game->category_id]) }}" class="hover:text-[#d3f86a]">{{ $game->category->nama_kategori }}</a>
        <span>/</span>
        <span class="text-[#f4f5ef]">{{ $game->judul }}</span>
    </div>

    {{-- Judul --}}
    <div class="mt-9 flex items-start justify-between gap-6">
        <div>
            <p class="text-[11px] font-semibold tracking-wide text-[#d3f86a]">KARYA KELAS XI RPL</p>
            <h1 class="font-['Space_Grotesk'] text-5xl lg:text-[56px] leading-tight font-bold mt-4">{{ $game->judul }}</h1>
            @if ($game->tagline)
                <p class="text-lg text-[#a0a6af] mt-4">{{ $game->tagline }}</p>
            @endif
        </div>
        <span class="shrink-0 rounded-lg bg-[#15181d] px-5 py-3 text-xs font-semibold text-[#d3f86a]">{{ $game->category->nama_kategori }}</span>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_428px] items-start">

        {{-- Kiri: cover + deskripsi --}}
        <div>
            <div class="aspect-video rounded-2xl overflow-hidden bg-[#15181d]">
                <img src="{{ $cover }}" alt="Cover {{ $game->judul }}" class="w-full h-full object-cover">
            </div>

            <h2 class="font-['Space_Grotesk'] text-3xl font-bold mt-12">Tentang gim ini</h2>
            <div class="mt-6 space-y-4 text-[#a0a6af] leading-7">
                @foreach ($paragraf as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>

            <div class="mt-9 rounded-xl bg-[#dde5cb] text-[#0c0e11] p-6">
                <p class="font-['Space_Grotesk'] text-2xl font-bold">Dibuat di kelas. Dimainkan siapa saja.</p>
                <p class="text-sm mt-3">Dukung karya teman-teman XI RPL dengan mencoba gim mereka.</p>
            </div>
        </div>

        {{-- Kanan: tombol main + tim --}}
        <div class="space-y-6">

            <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-7">
                <p class="text-[11px] font-semibold text-[#d3f86a]">{{ $bisaMain ? 'SIAP MELUNCUR?' : 'SEGERA HADIR' }}</p>
                <h2 class="font-['Space_Grotesk'] text-2xl font-bold mt-5">{{ $bisaMain ? 'Galaksi menunggumu.' : 'Tunggu tanggal mainnya.' }}</h2>

                @if ($bisaMain)
                    <p class="text-sm text-[#a0a6af] mt-6">Mainkan {{ $game->judul }} melalui itch.io.</p>
                    <a href="{{ $game->link_itch }}" target="_blank" rel="noopener"
                       class="mt-6 flex items-center justify-center h-[54px] bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">
                        Mainkan di itch.io ↗
                    </a>
                    <p class="text-[11px] text-[#a0a6af] mt-4">Membuka itch.io di tab baru.</p>
                @else
                    <p class="text-sm text-[#a0a6af] mt-6">Gim ini belum dirilis. Cek lagi nanti ya.</p>
                    <div class="mt-6 flex items-center justify-center h-[54px] bg-[#0c0e11] border border-[#2b3038] text-sm font-semibold text-[#a0a6af] rounded-lg">
                        Belum bisa dimainkan
                    </div>
                @endif

                <dl class="mt-6 space-y-3 text-sm">
                    <div class="grid grid-cols-[110px_1fr]"><dt class="text-[#a0a6af]">Kategori</dt><dd class="font-semibold">{{ $game->category->nama_kategori }}</dd></div>
                    <div class="grid grid-cols-[110px_1fr]"><dt class="text-[#a0a6af]">Pembuat</dt><dd class="font-semibold">{{ $game->nama_kelompok }}</dd></div>
                    <div class="grid grid-cols-[110px_1fr]"><dt class="text-[#a0a6af]">Kelas</dt><dd class="font-semibold">XI RPL</dd></div>
                </dl>

                <div class="mt-6 pt-5 border-t border-[#2b3038] flex flex-wrap gap-x-5 gap-y-2 text-xs font-semibold">
                    @if ($game->link_github)
                        <a href="{{ $game->link_github }}" target="_blank" rel="noopener" class="text-[#d3f86a]">Lihat kode di GitHub ↗</a>
                    @endif
                    <a href="{{ route('laporan', ['game' => $game->id]) }}" class="text-[#a0a6af] hover:text-[#d3f86a]">Laporkan masalah gim ini</a>
                </div>
            </div>

            <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-7">
                <p class="text-[11px] font-semibold text-[#d3f86a]">DI BALIK GIM</p>
                <h2 class="font-['Space_Grotesk'] text-3xl font-bold mt-3">{{ $game->nama_kelompok }}</h2>
                <p class="text-sm text-[#a0a6af] mt-3">Kenalan dengan tim pembuatnya.</p>

                <ul class="mt-6 space-y-5">
                    @forelse ($game->members as $m)
                        <li class="flex items-center gap-5">
                            <span class="text-xs font-semibold text-[#d3f86a]">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <div>
                                <p class="font-semibold text-sm">{{ $m->nama }}</p>
                                <p class="text-xs text-[#a0a6af] mt-1">{{ $m->peran }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-[#a0a6af]">Data anggota belum diisi.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection