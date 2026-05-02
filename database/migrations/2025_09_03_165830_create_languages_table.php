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
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique()->comment('Full language name (e.g., English, Spanish, Arabic)');
            $table->string('native_name', 100)->nullable()->comment('Language name in its native alphabet (e.g., العربية for Arabic)');
            $table->string('code', 2)->unique()->comment('ISO 639-1 two-letter language code (e.g., en, es, ar)');
            $table->string('locale', 5)->unique()->comment('Language locale code (e.g., en_US, es_ES, ar_SA)');
            $table->string('regional_name', 100)->nullable()->comment('Regional variant name if applicable');
            $table->boolean('is_rtl')->default(false)->comment('Right-to-left writing system');
            $table->boolean('is_active')->default(true)->comment('Language availability status');
            $table->integer('display_order')->default(0)->comment('Sorting order for UI display');
            $table->string('flag', 100)->nullable()->comment('Flag or icon reference');
            $table->timestamps();

            // Additional indexes
            $table->index('is_active');
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
