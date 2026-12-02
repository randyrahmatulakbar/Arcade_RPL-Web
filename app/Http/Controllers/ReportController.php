<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public const JENIS = [
        'Bug atau error',
        'Gim tidak bisa dibuka',
        'Link itch.io rusak',
        'Saran',
    ];

    public function create()
    {
        return view('pelaporan', [
            'games' => Game::orderBy('judul')->get(['id', 'judul']),
            'jenis' => self::JENIS,
        ]);
    }

    public function store(Request $request)
    {
        $anonim = $request->boolean('is_anonymous');

        $data = $request->validate([
            'game_id' => ['nullable', 'exists:games,id'],
            'jenis' => ['required', Rule::in(self::JENIS)],
            'alasan' => ['required', 'string', 'min:10', 'max:2000'],
            'email' => $anonim ? ['nullable'] : ['required', 'email', 'max:150'],
        ], [
            'jenis.required' => 'Pilih jenis laporan.',
            'jenis.in' => 'Jenis laporan tidak valid.',
            'alasan.required' => 'Ceritakan masalahnya dulu.',
            'alasan.min' => 'Ceritanya terlalu singkat, tambahkan sedikit lagi.',
            'email.required' => 'Email wajib diisi kalau tidak anonim.',
            'email.email' => 'Format email belum benar.',
            'game_id.exists' => 'Gim tidak ditemukan.',
        ]);

        Report::create([
            'game_id' => $data['game_id'] ?? null,        // kosong = laporan soal website
            'user_id' => $anonim ? null : $request->user()?->id,
            'jenis' => $data['jenis'],
            'email' => $anonim ? null : $data['email'],
            'alasan' => $data['alasan'],
            'is_anonymous' => $anonim,
            'status' => 'baru',
        ]);

        return redirect()->route('laporan')
            ->with('sukses', 'Laporanmu sudah terkirim. Makasih ya!');
    }
}