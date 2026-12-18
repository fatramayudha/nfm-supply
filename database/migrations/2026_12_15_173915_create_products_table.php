<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi kategori
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Identitas produk
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();

            // Harga produk
            $table->decimal('harga_retail', 12, 2);
            $table->decimal('harga_reseller_default', 12, 2)->nullable();

            // Persediaan
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(5);

            // Status produk
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};