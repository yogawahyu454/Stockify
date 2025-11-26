<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockOpname;

class StockController extends Controller
{
    // Halaman daftar transaksi stok
    public function index()
    {
        $transactions = StockTransaction::with(['product','user'])
            ->latest()
            ->paginate(10);

        return view('manager.stock.index', compact('transactions'));
    }

    // Form tambah transaksi (barang masuk / keluar)
    public function create(Request $request)
    {
        $products = Product::all();
        $type = $request->get('type'); // masuk / keluar

        return view('manager.stock.create', compact('products','type'));
    }

    // Simpan transaksi stok
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:masuk,keluar',
            'quantity'   => 'required|integer|min:1',
        ]);

        $data['user_id'] = auth()->id();

        $transaction = StockTransaction::create($data);

        // update stok produk
        $product = Product::find($data['product_id']);
        if ($data['type'] === 'masuk') {
            $product->increment('stock', $data['quantity']);
        } else {
            $product->decrement('stock', $data['quantity']);
        }

        return redirect()->route('manager.stock.index')->with('success','Transaksi berhasil dicatat.');
    }

    // Halaman stock opname
    public function opname()
{
    $products = Product::all();
    $opnames = StockOpname::with(['product','user'])->latest()->paginate(10);

    return view('manager.stock.opname', compact('products','opnames'));
}

public function storeOpname(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'real_stock' => 'required|integer|min:0',
        'notes'      => 'nullable|string'
    ]);

    $product = Product::find($request->product_id);

    StockOpname::create([
        'product_id'   => $product->id,
        'user_id'      => auth()->id(),
        'system_stock' => $product->stock,
        'real_stock'   => $request->real_stock,
        'difference'   => $request->real_stock - $product->stock,
        'notes'        => $request->notes,
    ]);

    $product->update(['stock' => $request->real_stock]);

    return redirect()->route('manager.stock.opname')->with('success','Stok opname dicatat.');
}

}
