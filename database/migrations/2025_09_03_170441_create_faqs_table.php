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
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question_en', 255);
            $table->string('question_ar', 255);
            $table->text('answer_en');
            $table->text('answer_ar');
            $table->foreignId('category_id')->nullable()->constrained('categories');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->json('tags')->nullable();
            $table->unsignedInteger('views')->default(0);

            $table->enum('target', ['general', 'service'])->default('general');
            $table->foreignId('service_id')->nullable()->constrained('our_services')->cascadeOnDelete();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
            $table->index('category_id');
            $table->index('is_featured');
            $table->index('target');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
