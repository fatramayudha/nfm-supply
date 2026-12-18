<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'kode_transaksi',
        'jenis_transaksi',
        'customer_id',
        'reseller_id',
        'user_id',
        'subtotal',
        'diskon',
        'biaya_pengiriman',
        'total_bayar',
        'status_transaksi',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reseller()
    {
        return $this->belongsTo(Reseller::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    public function stockReservations()
    {
        return $this->hasMany(StockReservation::class);
    }
}