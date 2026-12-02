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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')
                ->nullable()
                ->constrained('games')
                ->nullOnDelete(); // game dihapus, laporan tetap ada
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete(); // user dihapus atau pelapor tanpa login
            $table->string('jenis');                       // misal: bug, konten tidak pantas, lainnya
            $table->string('email')->nullable();           // untuk pelapor tanpa login
            $table->text('alasan');
            $table->boolean('is_anonymous')->default(false);
            $table->string('status')->default('baru');     // baru, diproses, selesai
            $table->timestamp('tanggal_lapor')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
