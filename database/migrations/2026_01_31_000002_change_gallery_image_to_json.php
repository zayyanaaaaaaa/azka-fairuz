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
        Schema::table('galleries', function (Blueprint $table) {
            // Buat kolom baru untuk JSON images
            $table->json('images_new')->nullable()->after('image');
        });

        // Migrate data dari image string ke array
        DB::statement('UPDATE galleries SET images_new = JSON_ARRAY(image) WHERE image IS NOT NULL');

        // Drop kolom lama
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        // Rename kolom baru
        Schema::table('galleries', function (Blueprint $table) {
            $table->renameColumn('images_new', 'image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->string('image')->nullable();
        });
    }
};

