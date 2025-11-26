<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index()
    {
        // Barang yang sudah dicek tapi belum dikonfirmasi akhir
        $incoming = StockTransaction::where('type', 'masuk')
            ->where('status', 'checked')
            ->latest()
            ->get();

        $outgoing = StockTransaction::where('type', 'keluar')
            ->where('status', 'checked')
            ->latest()
            ->get();

        return view('staff.stock', compact('incoming', 'outgoing'));
    }

    // Konfirmasi akhir stok
    public function confirm($id)
    {
        $transaction = StockTransaction::findOrFail($id);

        if ($transaction->status !== 'checked') {
            return back()->with('warning', 'Transaksi belum diperiksa atau sudah dikonfirmasi.');
        }

        $transaction->update([
            'status' => 'confirmed',
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
        ]);

        // Update stok produk
        $product = $transaction->product;
        if ($product) {
            if ($transaction->type === 'masuk') {
                $product->increment('stock', $transaction->quantity);
            } elseif ($transaction->type === 'keluar') {
                $product->decrement('stock', $transaction->quantity);
            }
        }

        return back()->with('success', 'Transaksi berhasil dikonfirmasi dan stok diperbarui.');
    }
}
