<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun uji
        User::create([
            'nama' => 'Admin Arcade',
            'email' => 'admin@arcade.test',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Pengunjung',
            'email' => 'user@arcade.test',
            'password' => 'user123',
            'role' => 'user',
        ]);

        // Kategori
        $action = Category::create(['nama_kategori' => 'Action']);
        $puzzle = Category::create(['nama_kategori' => 'Puzzle']);

        // Game 1 + anggota
        $game1 = Game::create([
            'category_id' => $action->id,
            'judul' => 'Contoh Game Satu',
            'tagline' => 'Bertahan sampai akhir.',
            'nama_kelompok' => 'Kelompok 1',
            'deskripsi' => 'Deskripsi contoh untuk game pertama.',
            'gambar_cover' => null,
            'link_itch' => 'https://itch.io/',
            'link_github' => 'https://github.com/',
        ]);
        $game1->members()->createMany([
            ['nama' => 'Anggota A', 'peran' => 'Programmer'],
            ['nama' => 'Anggota B', 'peran' => 'Desainer'],
        ]);

        // Game 2 + anggota
        $game2 = Game::create([
            'category_id' => $puzzle->id,
            'judul' => 'Contoh Game Dua',
            'tagline' => 'Pecahkan teka-tekinya.',
            'nama_kelompok' => 'Kelompok 2',
            'deskripsi' => 'Deskripsi contoh untuk game kedua.',
            'gambar_cover' => null,
            'link_itch' => 'https://itch.io/',
            'link_github' => 'https://github.com/',
        ]);
        $game2->members()->createMany([
            ['nama' => 'Anggota C', 'peran' => 'Programmer'],
            ['nama' => 'Anggota D', 'peran' => 'Artist'],
        ]);
    }
}