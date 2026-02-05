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
            $table->text('feature_1_title')->nullable();
            $table->text('feature_1_description')->nullable();
            $table->text('feature_2_title')->nullable();
            $table->text('feature_2_description')->nullable();
            $table->text('feature_3_title')->nullable();
            $table->text('feature_3_description')->nullable();
            $table->text('feature_4_title')->nullable();
            $table->text('feature_4_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->dropColumn([
                'feature_1_title', 'feature_1_description',
                'feature_2_title', 'feature_2_description',
                'feature_3_title', 'feature_3_description',
                'feature_4_title', 'feature_4_description',
            ]);
        });
    }
};
