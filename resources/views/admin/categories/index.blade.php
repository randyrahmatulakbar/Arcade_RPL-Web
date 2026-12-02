@extends('layouts.admin')

@section('title', 'Kelola Kategori | arcade 11 rpl')
@section('judul', 'Kelola kategori.')
@section('subjudul', 'Kategori dipakai untuk filter di katalog.')

@section('panel')
<div class="grid gap-8 xl:grid-cols-[1fr_340px] items-start">

    {{-- Daftar kategori --}}
    <div>
        <div class="rounded-xl border border-[#2b3038] bg-[#15181d] overflow-x-auto">
            <table class="w-full text-sm min-w-[420px]">
                <thead>
                    <tr class="text-left text-[11px] font-semibold tracking-wide text-[#a0a6af] border-b border-[#2b3038]">
                        <th class="py-5 pl-6 font-semibold">KATEGORI</th>
                        <th class="py-5 font-semibold">JUMLAH GIM</th>
                        <th class="py-5 pr-6 font-semibold">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $c)
                        <tr class="border-b border-[#2b3038] last:border-0 {{ $editing?->id === $c->id ? 'bg-[#232b10]/40' : '' }}">
                            <td class="py-4 pl-6">
                                <p class="font-semibold">{{ $c->nama_kategori }}</p>
                                @if ($c->deskripsi)
                                    <p class="text-xs text-[#a0a6af] mt-1">{{ $c->deskripsi }}</p>
                                @endif
                            </td>
                            <td class="text-[#a0a6af]">{{ $c->games_count }} gim</td>
                            <td class="pr-6">
                                <div class="flex items-center gap-4 text-xs font-semibold">
                                    <a href="{{ route('admin.categories.edit', $c) }}" class="text-[#d3f86a]">Ubah</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}"
                                          onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($c->nama_kategori) }}&quot;?')">
                                        @csrf @method('DELETE')
                                        <button class="text-[#ff7a7a]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-12 text-center text-[#a0a6af]">Belum ada kategori. Tambahkan lewat form di samping.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-xs text-[#a0a6af]">Kategori yang masih dipakai gim tidak bisa dihapus.</p>
    </div>

    {{-- Form tambah / ubah --}}
    <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-7">
        <h2 class="font-semibold text-lg">{{ $editing ? 'Ubah kategori' : 'Tambah kategori' }}</h2>

        <form method="POST"
              action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}"
              class="mt-6">
            @csrf
            @if ($editing) @method('PUT') @endif

            <label for="nama_kategori" class="block text-xs font-semibold">Nama kategori</label>
            <input id="nama_kategori" name="nama_kategori" type="text"
                   value="{{ old('nama_kategori', $editing?->nama_kategori) }}" placeholder="Contoh: Puzzle"
                   class="mt-2 w-full h-14 bg-[#0c0e11] border {{ $errors->has('nama_kategori') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
            @error('nama_kategori') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror

            <label for="deskripsi" class="block text-xs font-semibold mt-5">Deskripsi (opsional)</label>
            <input id="deskripsi" name="deskripsi" type="text"
                   value="{{ old('deskripsi', $editing?->deskripsi) }}" placeholder="Satu kalimat singkat"
                   class="mt-2 w-full h-14 bg-[#0c0e11] border {{ $errors->has('deskripsi') ? 'border-[#ff7a7a]' : 'border-[#2b3038]' }} rounded-lg px-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
            @error('deskripsi') <p class="text-xs text-[#ff7a7a] mt-2">{{ $message }}</p> @enderror

            <button type="submit" class="mt-6 w-full h-[54px] bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">
                Simpan kategori →
            </button>

            @if ($editing)
                <a href="{{ route('admin.categories.index') }}" class="block text-center text-xs font-semibold text-[#a0a6af] mt-4 hover:text-[#d3f86a]">Batal ubah</a>
            @endif
        </form>
    </div>
</div>
@endsection
