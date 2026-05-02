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
        Schema::create('product_gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('description_en')->nullable();
            $table->string('description_ar')->nullable();

            // Publication Settings
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->date('published_at')->nullable();

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_gallery_items');
    }
};
