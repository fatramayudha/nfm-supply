<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Reseller;
use App\Models\TierProductPrice;

class ResellerTier extends Model
{
    protected $table = 'reseller_tiers';

    protected $fillable = [
        'nama_tier',
        'deskripsi',
        'minimal_pembelian',
        'urutan',
        'status',
    ];

    public function resellers()
    {
        return $this->hasMany(Reseller::class);
    }

    public function tierProductPrices()
    {
        return $this->hasMany(TierProductPrice::class);
    }
}
