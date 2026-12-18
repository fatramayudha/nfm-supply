<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_recommendations', function (Blueprint $table) {
            $table->id();

            // Produk utama
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Produk yang direkomendasikan
            $table->foreignId('recommended_product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Skor rekomendasi
            $table->decimal('score', 8, 4)->default(0);

            // Sumber rekomendasi
            $table->string('sumber_rekomendasi')->default('manual');

            $table->timestamps();

            $table->unique([
                'product_id',
                'recommended_product_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_recommendations');
    }
};