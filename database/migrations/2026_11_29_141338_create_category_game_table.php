<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_game', function (Blueprint $table) {
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->primary(['game_id', 'category_id']);
        });

        // pindahkan kategori lama (kalau ada gim yang sudah terisi)
        DB::statement('insert into category_game (game_id, category_id) select id, category_id from games where category_id is not null');

        Schema::table('games', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->restrictOnDelete();
        });

        DB::statement('update games set category_id = (select category_id from category_game where game_id = games.id limit 1)');

        Schema::dropIfExists('category_game');
    }
};