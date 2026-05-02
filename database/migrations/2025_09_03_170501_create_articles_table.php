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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title_en', 100);
            $table->string('title_ar', 100);
            $table->string('short_description_en', 250);
            $table->string('short_description_ar', 250);
            $table->string('author_en', 100);
            $table->string('author_ar', 100);
            $table->string('slug', 120)->unique();
            $table->json('content');
            $table->json('transformed_content')->nullable();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_popular')->default(false);

            $table->unsignedInteger('reading_time')->default(0);
            $table->unsignedInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index('slug');
            $table->index('category_id');
            $table->index('is_active');
            $table->index('is_featured');
            $table->index('is_popular');
            $table->index('views');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
