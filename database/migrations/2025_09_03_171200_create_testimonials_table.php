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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 150);
            $table->string('name_ar', 150);
            $table->mediumText('content_en');
            $table->mediumText('content_ar');
            $table->unsignedTinyInteger('rating');
            $table->unsignedMediumInteger('position');
            $table->string('job_title');
            $table->boolean('active')->default(true);
            $table->foreignId('service_id')->nullable()->constrained('our_services');
            $table->timestamps();

            $table->index('active');
            $table->index('rating');
            $table->index('position');
            $table->index('service_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
