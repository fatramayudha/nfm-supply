<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'kode_barang',
        'nama_barang',
        'deskripsi',
        'gambar',
        'harga_retail',
        'harga_reseller_default',
        'stok',
        'stok_minimum',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tierProductPrices()
    {
        return $this->hasMany(TierProductPrice::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockReservations()
    {
        return $this->hasMany(StockReservation::class);
    }

    public function recommendations()
    {
        return $this->hasMany(ProductRecommendation::class);
    }

    public function recommendedIn()
    {
        return $this->hasMany(
            ProductRecommendation::class,
            'recommended_product_id'
        );
    }
}