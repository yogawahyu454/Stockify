<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockTransaction;
use App\Models\Category;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = StockTransaction::with('product');

        // Filter range tanggal
        if ($request->filled('date_start') && $request->filled('date_end')) {
            $query->whereBetween('created_at', [$request->date_start, $request->date_end]);
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter jenis transaksi
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->orderBy('created_at')->get();

        // Data untuk line chart
        $labels = $transactions->groupBy(fn($t) => $t->created_at->format('Y-m-d'))->keys();
        $masuk = [];
        $keluar = [];

        foreach ($labels as $date) {
            $masuk[] = $transactions->where('created_at', '>=', $date . ' 00:00:00')
                                    ->where('created_at', '<=', $date . ' 23:59:59')
                                    ->where('type', 'masuk')
                                    ->sum('quantity');

            $keluar[] = $transactions->where('created_at', '>=', $date . ' 00:00:00')
                                     ->where('created_at', '<=', $date . ' 23:59:59')
                                     ->where('type', 'keluar')
                                     ->sum('quantity');
        }

        $chart = [
            'labels' => $labels,
            'masuk'  => $masuk,
            'keluar' => $keluar,
        ];

        return view('admin.reports.index', compact('categories', 'chart', 'transactions'));
    }
}
