@extends('layouts.app')

@section('title', 'Panel Admin | arcade 11 rpl')

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-20 py-16">
    <p class="text-xs font-semibold text-[#d3f86a]">PANEL ADMIN</p>
    <h1 class="font-['Space_Grotesk'] text-5xl font-bold mt-4">Halo, {{ auth()->user()->nama }}.</h1>
    <p class="text-[#a0a6af] mt-4">Halaman sementara. Kelola gim, kategori, dan laporan menyusul.</p>
</div>
@endsection