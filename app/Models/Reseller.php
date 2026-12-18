<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reseller extends Model
{
    protected $table = 'resellers';

    protected $fillable = [
        'reseller_tier_id',
        'kode_reseller',
        'nama_reseller',
        'nama_toko',
        'email',
        'no_hp',
        'alamat',
        'tanggal_bergabung',
        'status',
    ];

    public function resellerTier()
    {
        return $this->belongsTo(ResellerTier::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}