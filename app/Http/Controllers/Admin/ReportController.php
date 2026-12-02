<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public const STATUS = ['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];

    public function index(Request $request)
    {
        $filter = array_key_exists($request->status, self::STATUS) ? $request->status : null;

        $reports = Report::with(['game', 'user'])
            ->when($filter, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('tanggal_lapor')
            ->orderByDesc('id')
            ->get();

        $hitung = Report::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.reports.index', [
            'reports' => $reports,
            'filter' => $filter,
            'hitung' => $hitung,
            'semua' => $hitung->sum(),
        ]);
    }

    public function show(Report $report)
    {
        $report->load(['game', 'user']);

        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(self::STATUS))],
        ]);

        $report->update($data);

        return back()->with('sukses', 'Status laporan diperbarui.');
    }
}
