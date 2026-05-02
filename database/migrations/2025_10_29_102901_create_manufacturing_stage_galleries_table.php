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
        Schema::create('manufacturing_stage_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturing_stage_id')->constrained('manufacturing_stages');
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('description_en')->nullable();
            $table->string('description_ar')->nullable();

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            // Statistics
            $table->unsignedInteger('views_count')->default(0);

            // Publication Settings
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable()->default(now());

            $table->timestamps();
            $table->softDeletes();

            $table->index('sort_order');
            $table->index('views_count');
            $table->index('is_published');
            $table->index('is_featured');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_stage_galleries');
    }
};
