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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // --- Field produk ---
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('slug')->unique();

            // ✅ Features dalam format JSON
            $table->json('features')->nullable();

            $table->string('image')->nullable();
            $table->integer('order')->nullable();
            $table->boolean('is_active')->default(true);

            // --- SEO fields ---
            $table->string('category')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
