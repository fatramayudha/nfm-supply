<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tier_product_prices', function (Blueprint $table) {
            $table->id();

            // Relasi ke tingkatan reseller
            $table->foreignId('reseller_tier_id')
                ->constrained('reseller_tiers')
                ->cascadeOnDelete();

            // Relasi ke produk
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Harga khusus berdasarkan tingkatan
            $table->decimal('harga_reseller', 12, 2);

            $table->timestamps();

            // Satu produk hanya punya satu harga untuk setiap tier
            $table->unique(['reseller_tier_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tier_product_prices');
    }
};