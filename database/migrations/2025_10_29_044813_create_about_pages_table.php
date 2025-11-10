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
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();

            // Hero Section
            $table->text('hero_title');
            $table->text('hero_description');
            $table->string('hero_image_main')->nullable();
            $table->string('hero_image_sm1')->nullable();
            $table->string('hero_image_sm2')->nullable();

            // About Section
            $table->string('about_badge', 100)->default('TENTANG KAMI');
            $table->string('about_title');
            $table->text('about_description_1');
            $table->text('about_description_2');
            $table->string('about_image')->nullable();

            // Vision & Mission
            $table->text('vision');
            $table->json('mission')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};