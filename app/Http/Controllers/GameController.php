<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function beranda()
    {
        // Gim unggulan (maksimal 3, diatur admin). Kalau belum ada yang ditandai,
        // sementara pakai 3 gim terbaru supaya beranda tidak kosong.
        $unggulan = Game::with('categories')->where('is_unggulan', true)->latest()->take(3)->get();
        if ($unggulan->isEmpty()) {
            $unggulan = Game::with('categories')->latest()->take(3)->get();
        }
        $totalGim = Game::count();

        return view('beranda', compact('unggulan', 'totalGim'));
    }

    public function katalog(Request $request)
    {
        $games = Game::with('categories')
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('judul', 'ilike', "%{$q}%")
                             ->orWhere('nama_kelompok', 'ilike', "%{$q}%")
            ))
            ->when($request->kategori, fn ($query, $id) => $query->whereHas(
                'categories', fn ($k) => $k->where('categories.id', $id)
            ))
            ->when(
                $request->urut === 'judul',
                fn ($query) => $query->orderBy('judul'),
                fn ($query) => $query->latest()
            )
            ->get();

        $categories = Category::withCount('games')->get();
        $totalGim = Game::count();
        $totalKelompok = Game::distinct('nama_kelompok')->count('nama_kelompok');

        return view('katalog', compact('games', 'categories', 'totalGim', 'totalKelompok'));
    }

    public function show(Game $game)
    {
        $game->load('categories', 'members');

        return view('detail', compact('game'));
    }
}