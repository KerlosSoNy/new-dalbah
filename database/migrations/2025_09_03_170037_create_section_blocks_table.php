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
        Schema::create('section_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('page_sections')->onDelete('cascade'); // Link to section
            $table->string('title');
            $table->string('key');
            $table->integer('position')->default(0); // Order within section
            $table->boolean('is_active')->default(true);
            $table->json('contents')->nullable();
            $table->timestamps();

            $table->unique(['section_id', 'key']);
            $table->index('position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_blocks');
    }
};
