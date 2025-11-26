<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =========================
        // 🔹 Summary untuk cards
        // =========================
        $totalProducts  = Product::count();
        $totalSuppliers = Supplier::count();
        $totalUsers     = User::count();

        $todayIn  = StockTransaction::whereDate('created_at', today())
                    ->where('type', 'masuk')
                    ->sum('quantity');

        $todayOut = StockTransaction::whereDate('created_at', today())
                    ->where('type', 'keluar')
                    ->sum('quantity');

        // =========================
        // 🔹 Grafik stok per produk
        // =========================
        $products    = Product::select('name', 'stock')->take(10)->get();
        $chartLabels = $products->pluck('name');
        $chartData   = $products->pluck('stock');

        // =========================
        // 🔹 Timeline aktivitas terbaru
        // =========================
        $recentActivities = StockTransaction::with(['product', 'user'])
            ->latest()
            ->take(10) // ambil 10 terakhir
            ->get();

        // =========================
        // 🔹 Kirim ke view
        // =========================
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalSuppliers',
            'totalUsers',
            'todayIn',
            'todayOut',
            'chartLabels',
            'chartData',
            'recentActivities'
        ));
    }
}
