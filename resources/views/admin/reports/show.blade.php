@extends('layouts.admin')

@php
    use App\Http\Controllers\Admin\ReportController as RC;
    $pelapor = $report->is_anonymous ? 'Anonim' : ($report->email ?: ($report->user?->email ?: 'Anonim'));
@endphp

@section('title', 'Detail Laporan | arcade 11 rpl')
@section('judul', 'Detail laporan.')
@section('subjudul', 'Laporan nomor #'.$report->id.($report->tanggal_lapor ? ' • masuk '.$report->tanggal_lapor->format('d/m/Y H:i') : ''))

@section('aksi')
    <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center h-[46px] px-5 border border-[#2b3038] text-sm font-semibold rounded-lg">← Kembali</a>
@endsection

@section('panel')
    <div class="rounded-2xl border border-[#2b3038] bg-[#15181d] p-8 max-w-[760px]">
        <dl class="grid gap-6 sm:grid-cols-2 text-sm">
            <div>
                <dt class="text-[11px] font-semibold tracking-wide text-[#a0a6af]">GIM</dt>
                <dd class="mt-2 font-semibold">
                    @if ($report->game)
                        <a href="{{ route('game.show', $report->game) }}" class="hover:text-[#d3f86a]">{{ $report->game->judul }}</a>
                    @else
                        Website / gim sudah dihapus
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[11px] font-semibold tracking-wide text-[#a0a6af]">JENIS</dt>
                <dd class="mt-2">{{ $report->jenis }}</dd>
            </div>
            <div>
                <dt class="text-[11px] font-semibold tracking-wide text-[#a0a6af]">PELAPOR</dt>
                <dd class="mt-2">{{ $pelapor }}</dd>
            </div>
            <div>
                <dt class="text-[11px] font-semibold tracking-wide text-[#a0a6af]">STATUS</dt>
                <dd class="mt-2">
                    <form method="POST" action="{{ route('admin.reports.status', $report) }}">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                class="h-9 rounded-full border border-[#2b3038] bg-[#0c0e11] px-3 text-xs font-semibold outline-none cursor-pointer">
                            @foreach (RC::STATUS as $k => $label)
                                <option value="{{ $k }}" @selected($report->status === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </dd>
            </div>
        </dl>

        <div class="mt-8 pt-8 border-t border-[#2b3038]">
            <p class="text-[11px] font-semibold tracking-wide text-[#a0a6af]">ISI LAPORAN</p>
            <p class="mt-3 text-sm leading-7 whitespace-pre-line">{{ $report->alasan }}</p>
        </div>
    </div>
@endsection
