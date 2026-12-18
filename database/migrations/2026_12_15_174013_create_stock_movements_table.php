<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            // Relasi ke produk
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Jenis perubahan stok
            $table->enum('jenis_pergerakan', [
                'masuk',
                'keluar',
                'penyesuaian'
            ]);

            // Jumlah dan kondisi stok
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('stok_sebelum');
            $table->unsignedInteger('stok_sesudah');

            // Referensi dan keterangan
            $table->string('referensi')->nullable();
            $table->text('keterangan')->nullable();

            // Admin yang mencatat perubahan
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};