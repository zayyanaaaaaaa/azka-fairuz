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
        Schema::table('education_levels', function (Blueprint $table) {
            $table->json('fokus_pembelajaran')->nullable()->after('learning_method');
            $table->json('jadwal_pelajaran')->nullable()->after('fokus_pembelajaran');
            $table->string('file_kurikulum')->nullable()->after('jadwal_pelajaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->dropColumn(['fokus_pembelajaran', 'jadwal_pelajaran', 'file_kurikulum']);
        });
    }
};
