<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // jika kamu punya kolom min_stock di tabel products, pakai itu
        // kalau tidak ada, pakai default threshold (mis. 10)
        $defaultThreshold = 10;

        if (Schema::hasColumn('products', 'min_stock')) {
            $lowStockCount = Product::whereColumn('stock', '<', 'min_stock')->count();
        } else {
            $lowStockCount = Product::where('stock', '<', $defaultThreshold)->count();
        }

        // jumlah masuk/keluar hari ini
        $todayIn  = StockTransaction::whereDate('created_at', today())
                    ->where('type', 'masuk')
                    ->sum('quantity');

        $todayOut = StockTransaction::whereDate('created_at', today())
                    ->where('type', 'keluar')
                    ->sum('quantity');

        // aktivitas terakhir (untuk Manager kita ambil hari ini atau terakhir 10)
        $recentActivities = StockTransaction::with(['product','user'])
            ->latest()
            ->take(10)
            ->get();

        return view('manager.dashboard', compact(
            'lowStockCount',
            'todayIn',
            'todayOut',
            'recentActivities'
        ));
    }
}
