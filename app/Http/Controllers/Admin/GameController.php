<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class GameController extends Controller
{
    private const MAKS_UNGGULAN = 3;

    public function index(Request $request)
    {
        $games = Game::with('categories')
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('judul', 'ilike', "%{$q}%")
                             ->orWhere('nama_kelompok', 'ilike', "%{$q}%")
            ))
            ->latest()
            ->get();

        $total = Game::count();

        return view('admin.games.index', compact('games', 'total'));
    }

    public function create()
    {
        return view('admin.games.form', $this->dataForm(new Game(['status' => 'rilis'])));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($request, $data) {
            if ($request->hasFile('gambar_cover')) {
                $data['gambar_cover'] = $request->file('gambar_cover')->store('covers', 'public');
            }

            $game = Game::create($data);
            $game->categories()->sync($request->input('category_ids', []));
            $this->simpanAnggota($game, $request->input('members', []));
        });

        return redirect()->route('admin.games.index')->with('sukses', 'Gim berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $game->load('members', 'categories');

        return view('admin.games.form', $this->dataForm($game));
    }

    public function update(Request $request, Game $game)
    {
        $data = $this->validasi($request, $game);

        DB::transaction(function () use ($request, $data, $game) {
            if ($request->hasFile('gambar_cover')) {
                if ($game->gambar_cover) {
                    Storage::disk('public')->delete($game->gambar_cover);
                }
                $data['gambar_cover'] = $request->file('gambar_cover')->store('covers', 'public');
            }

            $game->update($data);
            $game->categories()->sync($request->input('category_ids', []));
            $this->simpanAnggota($game, $request->input('members', []));
        });

        return redirect()->route('admin.games.index')->with('sukses', 'Perubahan gim disimpan.');
    }

    public function destroy(Game $game)
    {
        if ($game->gambar_cover) {
            Storage::disk('public')->delete($game->gambar_cover);
        }

        // kategori (pivot) dan anggota ikut terhapus (cascade), laporan tetap ada (set null)
        $game->delete();

        return redirect()->route('admin.games.index')->with('sukses', 'Gim dihapus.');
    }

    private function dataForm(Game $game): array
    {
        return [
            'game' => $game,
            'categories' => Category::orderBy('nama_kategori')->get(),
            'kelompokAda' => Game::whereNotNull('nama_kelompok')->distinct()->orderBy('nama_kelompok')->pluck('nama_kelompok'),
        ];
    }

    private function validasi(Request $request, ?Game $game = null): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['exists:categories,id'],
            'nama_kelompok' => ['required', 'string', 'max:100'],
            'link_itch' => ['required_if:status,rilis', 'nullable', 'url', 'max:255'],
            'link_github' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:rilis,segera'],
            'gambar_cover' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'members' => ['nullable', 'array', 'max:10'],
            'members.*.nama' => ['nullable', 'string', 'max:100'],
            'members.*.peran' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi kalau gim sudah rilis.',
            'category_ids.required' => 'Pilih minimal satu kategori.',
            'category_ids.min' => 'Pilih minimal satu kategori.',
            'url' => ':attribute harus berupa link lengkap (diawali https://).',
            'max' => ':attribute terlalu panjang.',
            'image' => 'File cover harus berupa gambar.',
            'mimes' => 'Cover harus PNG atau JPG.',
            'gambar_cover.max' => 'Ukuran cover maksimal 2 MB.',
            'exists' => 'Kategori tidak valid.',
        ], [
            'judul' => 'Judul gim',
            'deskripsi' => 'Deskripsi',
            'category_ids' => 'Kategori',
            'nama_kelompok' => 'Kelompok',
            'link_itch' => 'Link itch.io',
            'link_github' => 'Link GitHub',
        ]);

        $unggulan = $request->boolean('is_unggulan');

        if ($unggulan) {
            $jumlahLain = Game::where('is_unggulan', true)
                ->when($game, fn ($q) => $q->whereKeyNot($game->id))
                ->count();

            if ($jumlahLain >= self::MAKS_UNGGULAN) {
                throw ValidationException::withMessages([
                    'is_unggulan' => 'Gim unggulan maksimal '.self::MAKS_UNGGULAN.'. Matikan unggulan di gim lain dulu.',
                ]);
            }
        }

        unset($validated['members'], $validated['gambar_cover'], $validated['category_ids']);
        $validated['is_unggulan'] = $unggulan;

        return $validated;
    }

    private function simpanAnggota(Game $game, array $anggota): void
    {
        $game->members()->delete();

        $baris = collect($anggota)
            ->filter(fn ($a) => filled($a['nama'] ?? null))
            ->map(fn ($a) => ['nama' => trim($a['nama']), 'peran' => trim($a['peran'] ?? '') ?: '-'])
            ->values()
            ->all();

        if ($baris) {
            $game->members()->createMany($baris);
        }
    }
}