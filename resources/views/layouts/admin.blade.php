@extends('layouts.app')

{{--
    Layout halaman admin (daftar): judul + sidebar "Kelola data".
    Halaman anak mengisi: title, judul, subjudul, aksi (opsional), panel.
--}}
@section('content')
@php
    $menu = [
        ['label' => 'Gim',      'route' => route('admin.games.index'),      'aktif' => request()->routeIs('admin.games.*'),      'total' => \App\Models\Game::count()],
        ['label' => 'Kategori', 'route' => route('admin.categories.index'), 'aktif' => request()->routeIs('admin.categories.*'), 'total' => \App\Models\Category::count()],
        ['label' => 'Laporan',  'route' => route('admin.reports.index'),    'aktif' => request()->routeIs('admin.reports.*'),    'total' => \App\Models\Report::count()],
    ];
@endphp

<div class="max-w-[1440px] mx-auto px-6 lg:px-20 pt-[66px] pb-24">

    <div class="flex flex-wrap items-end justify-between gap-6">
        <div>
            <p class="text-xs font-semibold text-[#d3f86a]">PANEL ADMIN</p>
            <h1 class="font-['Space_Grotesk'] text-5xl font-bold mt-4">@yield('judul')</h1>
            <p class="text-[#a0a6af] mt-5">@yield('subjudul')</p>
        </div>
        @yield('aksi')
    </div>

    <div class="mt-12 grid gap-10 lg:grid-cols-[208px_1fr] items-start">

        {{-- Sidebar --}}
        <aside>
            <p class="font-semibold">Kelola data</p>
            <nav class="mt-5 space-y-2 text-sm">
                @foreach ($menu as $m)
                    <a href="{{ $m['route'] }}"
                       class="flex items-center justify-between h-[41px] px-3 rounded-lg
                              {{ $m['aktif'] ? 'bg-[#232b10] text-[#d3f86a] font-semibold' : 'text-[#a0a6af] hover:text-[#f4f5ef]' }}">
                        <span>{{ $m['label'] }}</span>
                        <span class="text-xs">{{ $m['total'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="mt-10 rounded-xl bg-[#15181d] p-4">
                <p class="text-sm font-semibold text-[#d3f86a]">Masuk sebagai admin.</p>
                <p class="text-xs text-[#a0a6af] mt-3 leading-5">Perubahan langsung tampil di katalog.</p>
            </div>
        </aside>

        {{-- Isi --}}
        <section class="min-w-0">
            @if (session('sukses'))
                <div class="mb-5 rounded-lg border border-[#3a4618] bg-[#232b10] text-[#d3f86a] text-sm px-4 py-3">{{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="mb-5 rounded-lg border border-[#ff7a7a]/40 bg-[#ff7a7a]/10 text-[#ff7a7a] text-sm px-4 py-3">{{ session('galat') }}</div>
            @endif

            @yield('panel')
        </section>
    </div>
</div>
@endsection
