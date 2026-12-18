<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('resellers', function (Blueprint $table) {
            $table->id();

            // Relasi tingkatan reseller
            $table->foreignId('reseller_tier_id')
                ->constrained('reseller_tiers')
                ->restrictOnDelete();

            // Identitas reseller
            $table->string('kode_reseller')->unique();
            $table->string('nama_reseller');
            $table->string('nama_toko')->nullable();
            $table->string('email')->nullable();
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();

            // Informasi keanggotaan
            $table->date('tanggal_bergabung');
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resellers');
    }
};