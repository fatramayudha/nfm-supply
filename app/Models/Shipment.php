<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'shipments';

    protected $fillable = [
        'transaction_id',
        'nama_kurir',
        'layanan_pengiriman',
        'nomor_resi',
        'nama_penerima',
        'no_hp_penerima',
        'alamat_pengiriman',
        'biaya_pengiriman',
        'status_pengiriman',
        'tanggal_dikirim',
        'tanggal_diterima',
    ];

    protected $casts = [
        'biaya_pengiriman' => 'decimal:2',
        'tanggal_dikirim' => 'datetime',
        'tanggal_diterima' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}