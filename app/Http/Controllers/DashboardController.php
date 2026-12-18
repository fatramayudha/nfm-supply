<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reseller;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalResellers = Reseller::count();

        $totalCategories = Category::count();

        $totalTransactions = Transaction::count();

        $totalRevenue = Transaction::whereIn(
            'status_transaksi',
            ['diproses', 'dikirim', 'selesai']
        )->sum('total_bayar');

        $lowStockProducts = Product::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->orderBy('stok')->limit(5)->get();

        $recentTransactions = Transaction::with([
            'customer',
            'reseller'
        ])->latest()->limit(5)->get();

        $salesChart = Transaction::selectRaw(
            'DATE(created_at) as tanggal, SUM(total_bayar) as total'
        )
            ->whereIn('status_transaksi', [
                'diproses',
                'dikirim',
                'selesai'
            ])
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalResellers',
            'totalCategories',
            'totalTransactions',
            'totalRevenue',
            'lowStockProducts',
            'recentTransactions',
            'salesChart'
        ));
    }
}