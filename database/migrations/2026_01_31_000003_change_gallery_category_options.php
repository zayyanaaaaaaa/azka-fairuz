<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop constraint terlebih dahulu
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        // Buat kolom baru dengan enum options yang baru
        Schema::table('galleries', function (Blueprint $table) {
            $table->enum('category', [
                'Ekstrakurikuler',
                'Lomba & Prestasi',
                'MPLS',
                'Study Tour'
            ])->default('Ekstrakurikuler');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->enum('category', [
                'Kegiatan Sekolah',
                'Ekstrakurikuler',
                'Event Khusus'
            ])->default('Kegiatan Sekolah');
        });
    }
};

