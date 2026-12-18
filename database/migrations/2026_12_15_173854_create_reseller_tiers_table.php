<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reseller_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tier');
            $table->text('deskripsi')->nullable();
            $table->decimal('minimal_pembelian', 12, 2)->default(0);
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reseller_tiers');
    }
};