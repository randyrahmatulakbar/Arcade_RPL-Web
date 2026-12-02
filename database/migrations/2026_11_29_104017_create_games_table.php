<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete(); // kategori yang masih punya game tidak bisa dihapus
            $table->string('judul');
            $table->string('tagline')->nullable();
            $table->string('nama_kelompok');
            $table->text('deskripsi');
            $table->string('gambar_cover')->nullable();
            $table->string('link_itch');
            $table->string('link_github')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
