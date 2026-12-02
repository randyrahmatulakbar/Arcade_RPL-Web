@extends('layouts.app')

@php
    $edit = $game->exists;

    // class input, merah kalau ada error
    $in = fn (string $f) => 'mt-2 w-full bg-[#0c0e11] border '.($errors->has($f) ? 'border-[#ff7a7a]' : 'border-[#2b3038]')
        .' rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]';

    $anggota = old('members', $game->members->map(fn ($m) => ['nama' => $m->nama, 'peran' => $m->peran])->all());
    if (empty($anggota)) {
        $anggota = [['nama' => '', 'peran' => ''], ['nama' => '', 'peran' => '']];
    }
    $status = old('status', $game->status ?: 'rilis');
    $kategoriDipilih = array_map('intval', old('category_ids', $game->categories->pluck('id')->all()));
@endphp

@section('title', ($edit ? 'Ubah gim' : 'Tambah gim').' | arcade 11 rpl')

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-20 pt-10 pb-24">

    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center gap-3 text-xs text-[#a0a6af]">
        <a href="{{ route('admin.games.index') }}" class="hover:text-[#d3f86a]">← Kembali ke kelola gim</a>
        <span>/</span>
        <span>Panel admin</span>
        <span>/</span>
        <span>{{ $edit ? 'Ubah gim' : 'Tambah gim' }}</span>
    </div>

    <div class="mt-8 flex items-end justify-between gap-6">
        <div>
            <p class="text-xs font-semibold text-[#d3f86a]">PANEL ADMIN</p>
            <h1 class="font-['Space_Grotesk'] text-5xl font-bold mt-4">{{ $edit ? 'Ubah gim.' : 'Tambah gim baru.' }}</h1>
            <p class="text-[#a0a6af] mt-5">
                {{ $edit ? 'Perbarui data gimnya, simpan, dan katalog ikut berubah.' : 'Isi data gimnya, simpan, dan langsung muncul di katalog.' }}
            </p>
        </div>
        <p class="hidden md:block text-[11px] tracking-wide text-[#a0a6af]">{{ $edit ? 'MODE UBAH DATA' : 'MODE TAMBAH DATA' }}</p>
    </div>

    @if ($errors->any())
        <div class="mt-8 rounded-lg border border-[#ff7a7a]/40 bg-[#ff7a7a]/10 text-[#ff7a7a] text-sm px-4 py-3">
            Ada isian yang belum benar. Cek kolom yang bertanda merah.
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $edit ? route('admin.games.update', $game) : route('admin.games.store') }}"
          class="mt-10 grid gap-8 lg:grid-cols-[1fr_368px] items-start">
        @csrf
        @if ($edit) @method('PUT') @endif

        {{-- ============ Kolom kiri ============ --}}
        <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-8 lg:p-[28px]">

            <h2 class="font-semibold">Informasi gim</h2>
            <p class="text-xs text-[#a0a6af] mt-2">Tampil di kartu katalog dan halaman detail.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="judul" class="block text-xs font-semibold">Judul gim</label>
                    <input id="judul" name="judul" type="text" value="{{ old('judul', $game->judul) }}" placeholder="Contoh: Orbit Rush" class="{{ $in('judul') }} h-[54px]">
                    @error('judul') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tagline" class="block text-xs font-semibold">Tagline</label>
                    <input id="tagline" name="tagline" type="text" value="{{ old('tagline', $game->tagline) }}" placeholder="Satu kalimat singkat tentang gimnya" class="{{ $in('tagline') }} h-[54px]">
                    @error('tagline') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-semibold">Deskripsi lengkap</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Ceritakan alur, tujuan, dan cara mainnya..." class="{{ $in('deskripsi') }} py-3.5 resize-y">{{ old('deskripsi', $game->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                </div>

                {{-- Kategori (boleh lebih dari satu) --}}
                <div>
                    <p class="block text-xs font-semibold">Kategori <span class="font-normal text-[#a0a6af]">(boleh lebih dari satu)</span></p>
                    <div class="mt-3 flex flex-wrap gap-2.5">
                        @foreach ($categories as $c)
                            <label class="cursor-pointer">
                                <input type="checkbox" name="category_ids[]" value="{{ $c->id }}" data-nama="{{ $c->nama_kategori }}"
                                       class="peer sr-only" @checked(in_array($c->id, $kategoriDipilih))>
                                <span class="inline-flex items-center h-10 px-3.5 rounded-lg border {{ $errors->has('category_ids') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} bg-[#0c0e11] text-sm text-[#a0a6af]
                                             peer-checked:bg-[#232b10] peer-checked:border-[#3a4618] peer-checked:text-[#d3f86a] peer-checked:font-semibold">{{ $c->nama_kategori }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('category_ids') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                    @if ($categories->isEmpty())
                        <p class="text-xs text-[#a0a6af] mt-2">Belum ada kategori. Tambahkan dulu di menu Kategori.</p>
                    @endif
                </div>

                <div>
                    <label for="nama_kelompok" class="block text-xs font-semibold">Kelompok</label>
                    <input id="nama_kelompok" name="nama_kelompok" type="text" list="daftar-kelompok"
                           value="{{ old('nama_kelompok', $game->nama_kelompok) }}" placeholder="Contoh: Kelompok 01" class="{{ $in('nama_kelompok') }} h-[54px]">
                    <datalist id="daftar-kelompok">
                        @foreach ($kelompokAda as $k) <option value="{{ $k }}"> @endforeach
                    </datalist>
                    @error('nama_kelompok') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Tautan --}}
            <div class="mt-8 pt-8 border-t border-[#2b3038]">
                <h2 class="font-semibold">Tautan gim</h2>
                <p class="text-xs text-[#a0a6af] mt-2">Tombol Mainkan di website mengarah ke link itch.io.</p>

                <div class="mt-6 space-y-5">
                    <div>
                        <label for="link_itch" class="block text-xs font-semibold">Link itch.io (wajib kalau sudah rilis)</label>
                        <input id="link_itch" name="link_itch" type="url" value="{{ old('link_itch', $game->link_itch) }}" placeholder="https://namastudio.itch.io/nama-gim" class="{{ $in('link_itch') }} h-[54px]">
                        @error('link_itch')
                            <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p>
                        @else
                            <p class="text-[11px] text-[#a0a6af] mt-2">Dibuka di tab baru saat pengunjung klik Mainkan.</p>
                        @enderror
                    </div>
                    <div>
                        <label for="link_github" class="block text-xs font-semibold">Link GitHub (opsional)</label>
                        <input id="link_github" name="link_github" type="url" value="{{ old('link_github', $game->link_github) }}" placeholder="https://github.com/..." class="{{ $in('link_github') }} h-[54px]">
                        @error('link_github') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Anggota --}}
            <div class="mt-8 pt-8 border-t border-[#2b3038]">
                <h2 class="font-semibold">Anggota kelompok</h2>
                <p class="text-xs text-[#a0a6af] mt-2">Tampil di halaman detail gim. Baris yang namanya kosong diabaikan.</p>

                <div id="daftar-anggota" class="mt-6 space-y-3">
                    @foreach ($anggota as $i => $a)
                        <div class="baris-anggota grid grid-cols-[1fr_1fr_46px] gap-3">
                            <input type="text" name="members[{{ $i }}][nama]" value="{{ $a['nama'] ?? '' }}" placeholder="Nama anggota" class="{{ $in('members.'.$i.'.nama') }} !mt-0 h-[46px]">
                            <input type="text" name="members[{{ $i }}][peran]" value="{{ $a['peran'] ?? '' }}" placeholder="Peran, mis. Game programmer" class="{{ $in('members.'.$i.'.peran') }} !mt-0 h-[46px]">
                            <button type="button" class="hapus-anggota h-[46px] rounded-lg border border-[#2b3038] text-[#a0a6af] hover:text-[#ff7a7a]" aria-label="Hapus anggota">✕</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="tambah-anggota" class="mt-4 text-xs font-semibold text-[#d3f86a]">+ Tambah anggota</button>
            </div>

            {{-- Status --}}
            <div class="mt-8 pt-8 border-t border-[#2b3038]">
                <h2 class="font-semibold">Status dan tampilan</h2>
                <p class="text-xs text-[#a0a6af] mt-2">Atur kapan gim bisa dimainkan apakah jadi sorotan di Beranda.</p>

                <p class="mt-6 text-xs font-semibold">Status gim</p>
                <div class="mt-2 flex gap-2">
                    @foreach (['rilis' => 'Sudah rilis', 'segera' => 'Segera hadir'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="{{ $val }}" class="peer sr-only" @checked($status === $val)>
                            <span class="inline-flex items-center h-10 px-3.5 rounded-lg border border-[#2b3038] bg-[#0c0e11] text-xs text-[#a0a6af]
                                         peer-checked:bg-[#232b10] peer-checked:border-[#3a4618] peer-checked:text-[#d3f86a] peer-checked:font-semibold">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
                <p class="text-[11px] text-[#a0a6af] mt-2">Gim "Segera hadir" tampil di katalog tanpa tombol Mainkan.</p>

                <label class="mt-5 flex items-center gap-3.5 rounded-lg border {{ $errors->has('is_unggulan') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} bg-[#0c0e11] p-4 cursor-pointer">
                    <input type="checkbox" name="is_unggulan" value="1" class="peer sr-only" @checked(old('is_unggulan', $game->is_unggulan))>
                    <span class="relative w-9 h-5 rounded-full bg-[#2b3038] shrink-0 transition
                                 peer-checked:bg-[#d3f86a]
                                 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:rounded-full after:bg-[#a0a6af] after:transition
                                 peer-checked:after:translate-x-4 peer-checked:after:bg-[#0c0e11]"></span>
                    <span>
                        <span class="block text-xs font-semibold">Jadikan gim unggulan</span>
                        <span class="block text-[11px] text-[#a0a6af] mt-1">Tampil di banner Beranda (maksimal 3 gim).</span>
                    </span>
                </label>
                @error('is_unggulan') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mt-8 pt-8 border-t border-[#2b3038] flex gap-3">
                <button type="submit" class="h-[46px] px-6 bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">Simpan gim →</button>
                <a href="{{ route('admin.games.index') }}" class="inline-flex items-center h-[46px] px-6 border border-[#2b3038] bg-[#0c0e11] text-sm font-semibold rounded-lg">Batal</a>
            </div>
        </div>

        {{-- ============ Kolom kanan ============ --}}
        <div class="space-y-6 lg:sticky lg:top-6">

            <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-6">
                <h2 class="font-semibold">Sampul gim</h2>

                <label for="gambar_cover" class="mt-5 relative block h-[200px] rounded-lg border border-dashed {{ $errors->has('gambar_cover') ? 'border-[#ff7a7a]' : 'border-[#3a4150]' }} bg-[#0c0e11] overflow-hidden cursor-pointer">
                    <img id="cover-img" src="{{ $game->gambar_cover ? asset('storage/'.$game->gambar_cover) : '' }}" alt=""
                         class="absolute inset-0 w-full h-full object-cover {{ $game->gambar_cover ? '' : 'hidden' }}">
                    <div id="cover-kosong" class="absolute inset-0 grid place-content-center justify-items-center text-center {{ $game->gambar_cover ? 'hidden' : '' }}">
                        <span class="w-10 h-10 rounded-lg bg-[#232b10] text-[#d3f86a] grid place-items-center">↑</span>
                        <p class="text-xs font-semibold mt-4">Klik untuk pilih gambar</p>
                        <p class="text-[11px] text-[#a0a6af] mt-2">atau tarik file ke sini</p>
                    </div>
                    <input id="gambar_cover" name="gambar_cover" type="file" accept="image/png,image/jpeg" class="absolute inset-0 opacity-0 cursor-pointer">
                </label>
                @error('gambar_cover')
                    <p class="text-xs text-[#ff7a7a] mt-3">{{ $message }}</p>
                @else
                    <p class="text-[11px] text-[#a0a6af] mt-3">PNG atau JPG, maks. 2 MB. Pakai rasio 16:9 biar pas di kartu.{{ $edit && $game->gambar_cover ? ' Kosongkan kalau tidak ingin mengganti.' : '' }}</p>
                @enderror
            </div>

            <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-6">
                <h2 class="font-semibold">Pratinjau di katalog</h2>
                <div class="mt-5 rounded-lg border border-[#2b3038] bg-[#0c0e11] overflow-hidden">
                    <div class="relative h-[140px] bg-[#1c2026] overflow-hidden">
                        <img id="pv-cover" src="{{ $game->gambar_cover ? asset('storage/'.$game->gambar_cover) : '' }}" alt=""
                             class="absolute inset-0 w-full h-full object-cover {{ $game->gambar_cover ? '' : 'hidden' }}">
                        <span id="pv-kategori" class="absolute top-3 left-3 rounded bg-[#0c0e11] px-2 py-1 text-[10px] font-semibold">Kategori</span>
                    </div>
                    <div class="p-5">
                        <p id="pv-judul" class="font-['Space_Grotesk'] text-xl font-bold">Judul gim</p>
                        <p id="pv-tagline" class="text-xs text-[#a0a6af] mt-3">Tagline tampil di sini.</p>
                        <div class="mt-5 flex items-center justify-between text-xs">
                            <span id="pv-kelompok">Kelompok 01</span>
                            <span class="font-semibold text-[#d3f86a]">Mainkan →</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Baris anggota baru --}}
<template id="tpl-anggota">
    <div class="baris-anggota grid grid-cols-[1fr_1fr_46px] gap-3">
        <input type="text" name="members[__i__][nama]" placeholder="Nama anggota" class="w-full h-[46px] bg-[#0c0e11] border border-[#2b3038] rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
        <input type="text" name="members[__i__][peran]" placeholder="Peran, mis. Game programmer" class="w-full h-[46px] bg-[#0c0e11] border border-[#2b3038] rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
        <button type="button" class="hapus-anggota h-[46px] rounded-lg border border-[#2b3038] text-[#a0a6af] hover:text-[#ff7a7a]" aria-label="Hapus anggota">✕</button>
    </div>
</template>

<script>
    const $ = (id) => document.getElementById(id);

    // --- Anggota dinamis ---
    let indeks = parseInt('{{ count($anggota) }}');
    $('tambah-anggota').addEventListener('click', () => {
        const html = $('tpl-anggota').innerHTML.replaceAll('__i__', indeks++);
        $('daftar-anggota').insertAdjacentHTML('beforeend', html);
    });
    $('daftar-anggota').addEventListener('click', (e) => {
        const tombol = e.target.closest('.hapus-anggota');
        if (tombol) tombol.closest('.baris-anggota').remove();
    });

    // --- Pratinjau kartu ---
    function sinkron() {
        $('pv-judul').textContent = $('judul').value.trim() || 'Judul gim';
        $('pv-tagline').textContent = $('tagline').value.trim() || 'Tagline tampil di sini.';
        $('pv-kelompok').textContent = $('nama_kelompok').value.trim() || 'Kelompok 01';
        const dipilih = [...document.querySelectorAll('input[name="category_ids[]"]:checked')].map((c) => c.dataset.nama);
        $('pv-kategori').textContent = dipilih.length ? dipilih.join(' • ') : 'Kategori';
    }
    ['judul', 'tagline', 'nama_kelompok'].forEach((id) => {
        $(id).addEventListener('input', sinkron);
    });
    document.querySelectorAll('input[name="category_ids[]"]').forEach((c) => c.addEventListener('change', sinkron));
    sinkron();

    // --- Pratinjau cover ---
    $('gambar_cover').addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        ['cover-img', 'pv-cover'].forEach((id) => { $(id).src = url; $(id).classList.remove('hidden'); });
        $('cover-kosong').classList.add('hidden');
    });
</script>
@endsection