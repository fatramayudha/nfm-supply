<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductReportController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('nama_barang')
            ->get();

        $totalProducts = $products->count();
        $activeProducts = $products->where('status', true)->count();
        $inactiveProducts = $products->where('status', false)->count();
        $totalStock = $products->sum('stok');

        return view('reports.products', compact(
            'products',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'totalStock'
        ));
    }
}
