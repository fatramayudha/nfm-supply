<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi
            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            // Informasi pembayaran
            $table->string('kode_pembayaran')->unique();
            $table->string('provider')->nullable();
            $table->enum('metode_pembayaran', [
                'cash',
                'transfer',
                'qris',
                'cod',
                'payment_gateway'
            ]);

            $table->decimal('jumlah_bayar', 12, 2);

            // Referensi dari payment gateway
            $table->string('referensi_provider')->nullable();

            // Status pembayaran
            $table->enum('status_pembayaran', [
                'pending',
                'berhasil',
                'gagal',
                'expired',
                'refund'
            ])->default('pending');

            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamp('expired_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};