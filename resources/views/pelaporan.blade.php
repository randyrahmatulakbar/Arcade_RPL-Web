@extends('layouts.app')

@section('title', 'Buat Laporan | arcade 11 rpl')

@section('content')
@php
    $in = fn (string $f) => 'mt-2 w-full bg-[#0c0e11] border '.($errors->has($f) ? 'border-[#ff7a7a]' : 'border-[#2b3038]')
        .' rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]';
    $jenisDipilih = old('jenis', $jenis[0]);
@endphp

<div class="max-w-[1440px] mx-auto px-6 lg:px-20 pt-[66px] pb-24">

    <div class="flex items-end justify-between gap-6">
        <div>
            <p class="text-xs font-semibold text-[#d3f86a]">BUG SPOTTED?</p>
            <h1 class="font-['Space_Grotesk'] text-4xl lg:text-5xl font-bold mt-4">Ketemu masalah? Kabari kami.</h1>
            <p class="text-[#a0a6af] mt-5">Laporanmu bantu XI RPL benerin gim dan website ini.</p>
        </div>
        <p class="hidden md:block text-[11px] tracking-wide text-[#a0a6af]">TANPA LOGIN JUGA BISA</p>
    </div>

    @if (session('sukses'))
        <div class="mt-8 rounded-lg border border-[#3a4618] bg-[#232b10] text-[#d3f86a] text-sm px-4 py-3">{{ session('sukses') }}</div>
    @endif

    <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_428px] items-start">

        {{-- Form --}}
        <form method="POST" action="{{ route('laporan.store') }}" class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-8 lg:p-[32px]">
            @csrf

            <h2 class="font-semibold text-lg">Detail laporan</h2>
            <p class="text-xs text-[#a0a6af] mt-2">Makin jelas ceritamu, makin cepat dicek.</p>

            <div class="mt-7">
                <label for="game_id" class="block text-xs font-semibold">Gim yang dilaporkan</label>
                <select id="game_id" name="game_id" class="{{ $in('game_id') }} h-14">
                    <option value="">Website (bukan soal gim tertentu)</option>
                    @foreach ($games as $g)
                        <option value="{{ $g->id }}" @selected(old('game_id', request('game')) == $g->id)>{{ $g->judul }}</option>
                    @endforeach
                </select>
                @error('game_id') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mt-7">
                <p class="text-xs font-semibold">Jenis laporan</p>
                <div class="mt-3 flex flex-wrap gap-2.5">
                    @foreach ($jenis as $j)
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis" value="{{ $j }}" class="peer sr-only" @checked($jenisDipilih === $j)>
                            <span class="inline-flex items-center h-10 px-3.5 rounded-lg border border-[#2b3038] bg-[#0c0e11] text-sm text-[#a0a6af]
                                         peer-checked:bg-[#232b10] peer-checked:border-[#3a4618] peer-checked:text-[#d3f86a] peer-checked:font-semibold">{{ $j }}</span>
                        </label>
                    @endforeach
                </div>
                @error('jenis') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mt-7">
                <label for="alasan" class="block text-xs font-semibold">Ceritakan masalahnya</label>
                <textarea id="alasan" name="alasan" rows="5"
                          placeholder="Apa yang terjadi? Di bagian mana, dan kamu pakai perangkat apa?"
                          class="{{ $in('alasan') }} py-4 resize-y">{{ old('alasan') }}</textarea>
                @error('alasan') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
            </div>

            <label class="mt-7 flex items-start gap-3.5 rounded-lg border border-[#2b3038] bg-[#0c0e11] p-4 cursor-pointer">
                <input id="is_anonymous" type="checkbox" name="is_anonymous" value="1" class="mt-1 w-5 h-5 accent-[#d3f86a]" @checked(old('is_anonymous'))>
                <span>
                    <span class="block text-sm font-semibold">Kirim sebagai anonim</span>
                    <span class="block text-xs text-[#a0a6af] mt-1">Emailmu tidak disimpan dan admin tidak tahu siapa pelapornya.</span>
                </span>
            </label>

            <div id="kolom-email" class="mt-7">
                <label for="email" class="block text-xs font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}"
                       placeholder="nama@email.com" class="{{ $in('email') }} h-14">
                @error('email')
                    <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                @else
                    <p class="text-[11px] text-[#a0a6af] mt-2">Dipakai buat kabari statusnya. Wajib diisi kalau tidak anonim.</p>
                @enderror
            </div>

            <div class="mt-8 pt-8 border-t border-[#2b3038] flex gap-3">
                <button type="submit" class="h-[54px] px-7 bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">Kirim laporan →</button>
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('katalog') }}"
                   class="inline-flex items-center h-[54px] px-6 border border-[#2b3038] bg-[#0c0e11] text-sm font-semibold rounded-lg">Batal</a>
            </div>
        </form>

        {{-- Samping --}}
        <aside>
            <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-7">
                <h2 class="font-semibold text-lg">Setelah kamu kirim</h2>
                <ol class="mt-6 space-y-5">
                    @foreach ([
                        ['Laporan masuk', 'Terkirim ke admin kelas.'],
                        ['Dicek admin', 'Admin cek gim dan tautannya.'],
                        ['Diperbaiki', 'Kalau kamu isi email, kami kabari.'],
                    ] as $i => [$judul, $ket])
                        <li class="flex gap-5 {{ $i > 0 ? 'pt-5 border-t border-[#2b3038]' : '' }}">
                            <span class="text-xs font-semibold text-[#d3f86a] pt-0.5">{{ sprintf('%02d', $i + 1) }}</span>
                            <div>
                                <p class="font-semibold text-sm">{{ $judul }}</p>
                                <p class="text-xs text-[#a0a6af] mt-2">{{ $ket }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="mt-6 rounded-xl bg-[#15181d] p-4">
                <p class="text-sm font-semibold text-[#d3f86a]">Biar cepat dicek.</p>
                <p class="text-xs text-[#a0a6af] mt-3 leading-5">Sebutkan langkah yang kamu lakukan sebelum masalahnya muncul.</p>
            </div>

            <p class="mt-6 text-[11px] text-[#a0a6af]">Laporanmu cuma bisa dilihat admin.</p>
        </aside>
    </div>
</div>

<script>
    const anonim = document.getElementById('is_anonymous');
    const kolomEmail = document.getElementById('kolom-email');
    const email = document.getElementById('email');
    function aturEmail() {
        email.disabled = anonim.checked;
        kolomEmail.classList.toggle('opacity-40', anonim.checked);
    }
    anonim.addEventListener('change', aturEmail);
    aturEmail();
</script>
@endsection