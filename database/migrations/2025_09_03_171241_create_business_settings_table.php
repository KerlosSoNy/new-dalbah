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
        Schema::create('business_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key_name', 191);
            $table->longText('value')->nullable();
            $table->string('settings_type', 191);
            $table->foreignId('setting_level_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->index('key_name');
            $table->index('settings_type');
            $table->index('setting_level_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_settings');
    }
};
