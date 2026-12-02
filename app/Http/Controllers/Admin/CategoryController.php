<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('games')->orderBy('nama_kategori')->get(),
            'editing' => null,
        ]);
    }

    public function edit(Category $category)
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('games')->orderBy('nama_kategori')->get(),
            'editing' => $category,
        ]);
    }

    public function store(Request $request)
    {
        Category::create($this->validasi($request));

        return redirect()->route('admin.categories.index')->with('sukses', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validasi($request));

        return redirect()->route('admin.categories.index')->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        $jumlah = $category->games()->count();

        if ($jumlah > 0) {
            return back()->with('galat', "Kategori \"{$category->nama_kategori}\" masih dipakai {$jumlah} gim, jadi tidak bisa dihapus.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('sukses', 'Kategori dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:150'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'max' => ':attribute terlalu panjang.',
        ], [
            'nama_kategori' => 'Nama kategori',
            'deskripsi' => 'Deskripsi',
        ]);
    }
}
