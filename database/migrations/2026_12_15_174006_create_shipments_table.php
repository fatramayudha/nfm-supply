<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi
            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            // Informasi kurir
            $table->string('nama_kurir')->nullable();
            $table->string('layanan_pengiriman')->nullable();
            $table->string('nomor_resi')->nullable();

            // Informasi penerima
            $table->string('nama_penerima');
            $table->string('no_hp_penerima', 20);
            $table->text('alamat_pengiriman');

            // Biaya pengiriman
            $table->decimal('biaya_pengiriman', 12, 2)->default(0);

            // Status pengiriman
            $table->enum('status_pengiriman', [
                'menunggu',
                'dikemas',
                'dikirim',
                'diterima',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamp('tanggal_dikirim')->nullable();
            $table->timestamp('tanggal_diterima')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};