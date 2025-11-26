<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Barang yang belum diperiksa
        $incoming = StockTransaction::where('type', 'masuk')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $outgoing = StockTransaction::where('type', 'keluar')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('staff.dashboard', compact('incoming', 'outgoing'));
    }

    // Tombol di dashboard hanya menandai barang sudah dicek/disiapkan
    public function markChecked($id)
    {
        $transaction = StockTransaction::findOrFail($id);

        if ($transaction->status !== 'pending') {
            return back()->with('warning', 'Transaksi sudah diperiksa sebelumnya.');
        }

        $transaction->update([
            'status' => 'checked',
        ]);

        return back()->with('success', 'Barang telah ditandai sebagai sudah dicek/disiapkan.');
    }
}
