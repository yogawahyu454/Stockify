<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Halaman utama laporan
    public function index()
    {
        return view('manager.reports.index');
    }

    // Laporan stok barang
    public function stock(Request $request)
{
    $query = \App\Models\Product::with('category');

    // Filter kategori
    if ($request->filled('category')) {
        $query->whereHas('category', function($q) use ($request) {
            $q->where('id', $request->category);
        });
    }

    // Filter periode (tanggal dibuat)
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
    }

    $products = $query->get();
    $categories = \App\Models\Category::all();

    return view('manager.reports.stock', compact('products', 'categories'));
}

    // Laporan barang masuk & keluar
    public function transactions()
    {
        $transactions = StockTransaction::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        return view('manager.reports.transactions', compact('transactions'));
    }
}
