@extends('layouts.admin')

@section('title', 'Kelola Gim | arcade 11 rpl')
@section('judul', 'Kelola gim.')
@section('subjudul', 'Tambah, ubah, atau hapus gim yang tampil di katalog.')

@section('aksi')
    <a href="{{ route('admin.games.create') }}"
       class="inline-flex items-center h-[54px] px-7 bg-[#d3f86a] text-[#0c0e11] text-sm font-semibold rounded-lg hover:brightness-95">
        + Tambah gim
    </a>
@endsection

@section('panel')
    {{-- Pencarian --}}
    <form method="GET" action="{{ route('admin.games.index') }}" class="relative">
        <svg class="absolute left-5 top-1/2 -translate-y-1/2 text-[#a0a6af]" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kelompok..."
               class="w-full h-14 bg-[#15181d] border border-[#2b3038] rounded-lg pl-12 pr-4 text-sm outline-none placeholder:text-[#a0a6af] focus:border-[#d3f86a]">
    </form>

    {{-- Tabel --}}
    <div class="mt-5 rounded-xl border border-[#2b3038] bg-[#15181d] overflow-x-auto">
        <table class="w-full text-sm min-w-[760px]">
            <thead>
                <tr class="text-left text-[11px] font-semibold tracking-wide text-[#a0a6af] border-b border-[#2b3038]">
                    <th class="py-4 pl-6 font-semibold">GIM</th>
                    <th class="py-4 font-semibold">KATEGORI</th>
                    <th class="py-4 font-semibold">KELOMPOK</th>
                    <th class="py-4 font-semibold">LINK</th>
                    <th class="py-4 pr-6 font-semibold">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($games as $game)
                    <tr class="border-b border-[#2b3038] last:border-0">
                        <td class="py-4 pl-6">
                            <div class="flex items-center gap-3.5">
                                <div class="w-14 h-10 rounded-md bg-[#1c2026] overflow-hidden shrink-0">
                                    @if ($game->gambar_cover)
                                        <img src="{{ asset('storage/'.$game->gambar_cover) }}" alt="" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold">
                                        {{ $game->judul }}
                                        @if ($game->is_unggulan)
                                            <span class="ml-1 text-[10px] font-semibold text-[#d3f86a] align-middle">★ UNGGULAN</span>
                                        @endif
                                        @if ($game->status === 'segera')
                                            <span class="ml-1 text-[10px] font-semibold text-[#a0a6af] align-middle">SEGERA HADIR</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-[#a0a6af] mt-1 truncate max-w-[280px]">{{ $game->tagline }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex flex-wrap gap-1.5 pr-3">
                                @foreach ($game->categories as $c)
                                    <span class="inline-block rounded-full border border-[#2b3038] bg-[#0c0e11] px-3 py-1.5 text-xs font-semibold">{{ $c->nama_kategori }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-[#a0a6af]">{{ $game->nama_kelompok }}</td>
                        <td>
                            @if ($game->link_itch)
                                <a href="{{ $game->link_itch }}" target="_blank" rel="noopener" class="text-xs font-semibold text-[#d3f86a]">itch.io ↗</a>
                            @else
                                <span class="text-xs text-[#a0a6af]">-</span>
                            @endif
                        </td>
                        <td class="pr-6">
                            <div class="flex items-center gap-4 text-xs font-semibold">
                                <a href="{{ route('admin.games.edit', $game) }}" class="text-[#d3f86a]">Ubah</a>
                                <form method="POST" action="{{ route('admin.games.destroy', $game) }}"
                                      onsubmit="return confirm('Hapus gim &quot;{{ addslashes($game->judul) }}&quot;? Anggota ikut terhapus, laporan tetap tersimpan.')">
                                    @csrf @method('DELETE')
                                    <button class="text-[#ff7a7a]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-16 text-center text-[#a0a6af]">
                            {{ request('q') ? 'Tidak ada gim yang cocok dengan pencarianmu.' : 'Belum ada gim. Klik "Tambah gim" untuk mulai.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="mt-5 text-sm text-[#a0a6af]">Menampilkan {{ $games->count() }} dari {{ $total }} gim</p>
@endsection
