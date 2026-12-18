<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_reservations', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi
            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            // Relasi ke produk
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Jumlah stok yang dicadangkan
            $table->unsignedInteger('jumlah');

            // Batas waktu pencadangan
            $table->timestamp('expires_at')->nullable();

            // Status pencadangan
            $table->enum('status', [
                'aktif',
                'digunakan',
                'dilepaskan',
                'kedaluwarsa'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_reservations');
    }
};