<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'transaction_id',
        'kode_pembayaran',
        'provider',
        'metode_pembayaran',
        'jumlah_bayar',
        'referensi_provider',
        'status_pembayaran',
        'dibayar_pada',
        'expired_pada',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'dibayar_pada' => 'datetime',
        'expired_pada' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}