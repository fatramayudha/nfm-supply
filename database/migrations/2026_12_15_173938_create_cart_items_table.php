<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke keranjang
            $table->foreignId('cart_id')
                ->constrained('carts')
                ->cascadeOnDelete();

            // Relasi ke produk
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Jumlah dan harga produk
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);

            $table->timestamps();

            // Produk yang sama tidak dibuat sebagai baris ganda
            $table->unique(['cart_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};