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
        Schema::create('our_services', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('description_en');
            $table->text('description_ar');
            $table->unsignedInteger('order')->default(0);

            $table->string('slug')->unique();

            $table->json('stages')->nullable();
            $table->json('steps')->nullable();
            $table->json('features');
            // $table->json('target_audience');
            $table->json('why_choose_us')->nullable();

            $table->boolean('active')->default(true);

            $table->timestamps();

            $table->index('active');
            $table->index('title_en');
            $table->index('title_ar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('our_services');
    }
};
