<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRecommendation extends Model
{
    protected $table = 'product_recommendations';

    protected $fillable = [
        'product_id',
        'recommended_product_id',
        'score',
        'sumber_rekomendasi',
    ];

    protected $casts = [
        'score' => 'decimal:4',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function recommendedProduct()
    {
        return $this->belongsTo(
            Product::class,
            'recommended_product_id'
        );
    }
}