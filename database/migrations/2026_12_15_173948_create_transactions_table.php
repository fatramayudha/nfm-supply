<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Kode transaksi
            $table->string('kode_transaksi')->unique();

            // Jenis transaksi: retail atau reseller
            $table->enum('jenis_transaksi', ['retail', 'reseller']);

            // Identitas pembeli
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('reseller_id')
                ->nullable()
                ->constrained('resellers')
                ->restrictOnDelete();

            // Admin yang memproses transaksi
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Ringkasan pembayaran
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('biaya_pengiriman', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);

            // Status transaksi
            $table->enum('status_transaksi', [
                'pending',
                'diproses',
                'dikirim',
                'selesai',
                'dibatalkan'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};