@extends('layouts.app')

@section('title', 'Katalog | arcade 11 rpl')

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-20 py-12">

    <p class="text-xs font-semibold text-[#d3f86a]">NEW SKILL UNLOCKED</p>
    <div class="flex items-end justify-between mt-4">
        <h1 class="font-['Space_Grotesk'] text-5xl font-bold">Temukan gim favoritmu.</h1>
        <p class="hidden md:block text-xs text-[#a0a6af]">
            {{ str_pad($totalGim, 2, '0', STR_PAD_LEFT) }} GIM / {{ str_pad($totalKelompok, 2, '0', STR_PAD_LEFT) }} KELOMPOK
        </p>
    </div>
    <p class="text-[#a0a6af] mt-5">Dari petualangan Horor sampai Tembakan. Semua lahir dari ide kelas XI RPL.</p>

    {{-- Pencarian (juga membawa kategori dan urutan yang sedang aktif) --}}
    <form id="form-katalog" action="{{ route('katalog') }}" method="GET" class="mt-8">
        @if (request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        <div class="flex items-center gap-3 bg-[#15181d] border border-[#2b3038] rounded-lg px-5 focus-within:border-[#d3f86a]">
            <span class="text-[#a0a6af]">⌕</span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama gim atau kelompok…"
                   class="w-full bg-transparent py-4 text-sm outline-none placeholder:text-[#a0a6af]">
        </div>
    </form>

    <div class="grid gap-8 mt-12 lg:grid-cols-[208px_1fr]">

        {{-- Filter --}}
        <aside>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Filter gim</h2>
                <a href="{{ route('katalog') }}" class="text-xs text-[#d3f86a]">Reset</a>
            </div>

            <p class="text-[11px] font-semibold text-[#a0a6af] mt-8">KATEGORI</p>
            <div class="mt-3 space-y-2 text-sm">
                @php $aktif = request('kategori'); @endphp

                <a href="{{ route('katalog', array_filter(['q' => request('q')])) }}"
                   class="flex justify-between rounded-lg px-3 py-2.5 {{ !$aktif ? 'bg-[#242d1a] text-[#d3f86a] font-semibold' : 'text-[#a0a6af]' }}">
                    <span>Semua kategori</span><span class="text-xs">{{ $totalGim }}</span>
                </a>

                @foreach ($categories as $c)
                    <a href="{{ route('katalog', array_filter(['q' => request('q'), 'kategori' => $c->id])) }}"
                       class="flex justify-between rounded-lg px-3 py-2.5 {{ $aktif == $c->id ? 'bg-[#242d1a] text-[#d3f86a] font-semibold' : 'text-[#a0a6af]' }}">
                        <span>{{ $c->nama_kategori }}</span><span class="text-xs">{{ $c->games_count }}</span>
                    </a>
                @endforeach
            </div>

            <div class="mt-8 bg-[#15181d] rounded-lg p-4">
                <p class="text-sm font-semibold text-[#d3f86a]">100% karya kelas.</p>
                <p class="text-xs text-[#a0a6af] mt-2">Dibuat dengan ide XI RPL.</p>
            </div>
        </aside>

        {{-- Hasil --}}
        <section>
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#a0a6af]">Menampilkan {{ $games->count() }} dari {{ $totalGim }} gim</p>
                <select name="urut" form="form-katalog" onchange="this.form.submit()"
                        class="bg-[#15181d] border border-[#2b3038] rounded-lg px-3 py-2.5 text-xs outline-none">
                    <option value="terbaru" @selected(request('urut') !== 'judul')>Terbaru</option>
                    <option value="judul" @selected(request('urut') === 'judul')>Judul A–Z</option>
                </select>
            </div>

            <div class="grid gap-5 mt-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($games as $g)
                    @include('partials.game-card', ['g' => $g])
                @empty
                    <p class="text-[#a0a6af] md:col-span-2 xl:col-span-3">Gim tidak ditemukan.</p>
                @endforelse
            </div>

            @if ($games->isNotEmpty())
                <p class="text-center text-xs text-[#a0a6af] mt-10">Udah semua, nih. Saatnya pilih dan main!</p>
            @endif
        </section>
    </div>
</div>
@endsection