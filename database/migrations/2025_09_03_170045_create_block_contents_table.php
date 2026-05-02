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
        Schema::create('block_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained('pages')->onDelete('cascade');
            $table->foreignId('section_id')->nullable()->constrained('page_sections')->onDelete('cascade');
            $table->foreignId('block_id')->nullable()->constrained('section_blocks')->onDelete('cascade');
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->boolean('active')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->json('details');
            $table->json('transformed_details')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('block_contents');
    }
};
