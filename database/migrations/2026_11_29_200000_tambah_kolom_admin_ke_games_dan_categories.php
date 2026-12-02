<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            // rilis = Sudah rilis, segera = Segera hadir
            $table->string('status')->default('rilis')->after('link_github');
            $table->boolean('is_unggulan')->default(false)->after('status');
            // Gim "Segera hadir" boleh belum punya link itch.io
            $table->string('link_itch')->nullable()->change();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('deskripsi')->nullable()->after('nama_kategori');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('deskripsi');
        });

        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn(['status', 'is_unggulan']);
            $table->string('link_itch')->nullable(false)->change();
        });
    }
};
