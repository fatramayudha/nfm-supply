<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TierProductPrice extends Model
{
    protected $table = 'tier_product_prices';

    protected $fillable = [
        'reseller_tier_id',
        'product_id',
        'harga_reseller',
    ];

    public function resellerTier()
    {
        return $this->belongsTo(ResellerTier::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}