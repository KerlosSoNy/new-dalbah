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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 80)->unique();
            $table->string('name_ar', 80)->unique();
            $table->string('slug', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('description_en', 250)->nullable();
            $table->string('description_ar', 250)->nullable();
            $table->string('color', 10)->nullable();
            $table->enum('type', ['faq', 'article', 'gallery', 'product'])->default('faq');
            $table->timestamps();

            $table->index('is_active');
            $table->index('sort_order');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
