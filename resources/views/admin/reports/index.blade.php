@extends('layouts.admin')

@php
    use App\Http\Controllers\Admin\ReportController as RC;

    $tab = [
        ['kunci' => null, 'label' => 'Semua', 'total' => $semua],
        ...collect(RC::STATUS)->map(fn ($label, $k) => ['kunci' => $k, 'label' => $label, 'total' => $hitung[$k] ?? 0])->values()->all(),
    ];

    // warna pil status per baris
    $warna = [
        'baru' => 'bg-[#0c0e11] border-[#2b3038] text-[#f4f5ef]',
        'diproses' => 'bg-[#232b10] border-[#3a4618] text-[#d3f86a]',
        'selesai' => 'bg-[#0c0e11] border-[#2b3038] text-[#f4f5ef]',
    ];
@endphp

@section('title', 'Laporan Masuk | arcade 11 rpl')
@section('judul', 'Laporan masuk.')
@section('subjudul', 'Laporan dari pengunjung. Cuma admin yang bisa lihat halaman ini.')

@section('panel')
    {{-- Tab filter --}}
    <div class="flex flex-wrap gap-2.5">
        @foreach ($tab as $t)
            @php $aktif = $filter === $t['kunci']; @endphp
            <a href="{{ $t['kunci'] ? route('admin.reports.index', ['status' => $t['kunci']]) : route('admin.reports.index') }}"
               class="inline-flex items-center gap-2 h-10 px-3.5 rounded-lg border text-sm
                      {{ $aktif ? 'bg-[#232b10] border-[#3a4618] text-[#d3f86a] font-semibold' : 'bg-[#15181d] border-[#2b3038] text-[#a0a6af] hover:text-[#f4f5ef]' }}">
                {{ $t['label'] }} <span class="text-xs">{{ $t['total'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-5 rounded-xl border border-[#2b3038] bg-[#15181d] overflow-x-auto">
        <table class="w-full text-sm min-w-[860px]">
            <thead>
                <tr class="text-left text-[11px] font-semibold tracking-wide text-[#a0a6af] border-b border-[#2b3038]">
                    <th class="py-5 pl-6 font-semibold">GIM</th>
                    <th class="py-5 font-semibold">JENIS</th>
                    <th class="py-5 font-semibold">ISI LAPORAN</th>
                    <th class="py-5 font-semibold">PELAPOR</th>
                    <th class="py-5 font-semibold">STATUS</th>
                    <th class="py-5 pr-6 font-semibold">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $r)
                    @php
                        $pelapor = $r->is_anonymous ? 'Anonim' : ($r->email ?: ($r->user?->email ?: 'Anonim'));
                    @endphp
                    <tr class="border-b border-[#2b3038] last:border-0 align-middle">
                        <td class="py-5 pl-6 font-semibold">{{ $r->game?->judul ?? 'Website / gim dihapus' }}</td>
                        <td class="pr-4">{{ $r->jenis }}</td>
                        <td class="pr-4 text-[#a0a6af]"><span class="block max-w-[300px] truncate">{{ $r->alasan }}</span></td>
                        <td class="pr-4 text-[#a0a6af]">{{ $pelapor }}</td>
                        <td class="pr-4">
                            <form method="POST" action="{{ route('admin.reports.status', $r) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" aria-label="Ubah status"
                                        class="h-8 rounded-full border px-3 text-xs font-semibold outline-none cursor-pointer {{ $warna[$r->status] ?? $warna['baru'] }}">
                                    @foreach (RC::STATUS as $k => $label)
                                        <option value="{{ $k }}" @selected($r->status === $k) class="bg-[#15181d] text-[#f4f5ef]">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="pr-6">
                            <a href="{{ route('admin.reports.show', $r) }}" class="text-xs font-semibold text-[#d3f86a]">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-16 text-center text-[#a0a6af]">Belum ada laporan{{ $filter ? ' dengan status ini' : '' }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="mt-5 text-xs text-[#a0a6af]">Status bisa diubah admin lewat dropdown di tiap baris.</p>
@endsection
