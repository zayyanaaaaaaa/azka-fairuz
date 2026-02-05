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
            $table->json('subjects')->nullable(); // Mata pelajaran
            $table->longText('learning_focus')->nullable(); // Fokus pembelajaran
            $table->longText('learning_method')->nullable(); // Metode pembelajaran
            $table->longText('graduate_competencies')->nullable(); // Output kompetensi lulusan
            $table->string('download_syllabus')->nullable(); // File silabus
            $table->string('schedule_url')->nullable(); // URL jadwal pelajaran
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->dropColumn(['subjects', 'learning_focus', 'learning_method', 'graduate_competencies', 'download_syllabus', 'schedule_url']);
        });
    }
};
