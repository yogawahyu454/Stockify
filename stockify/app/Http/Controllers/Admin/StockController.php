<?php

namespace App\Http\Controllers\Admin;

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
        $transactions = StockTransaction::with('product', 'user')
            ->latest()
            ->paginate(10);

        $products = Product::all(); // 👉 penting biar tidak undefined

        return view('admin.stock.index', compact('transactions', 'products'));
    }

    // Form tambah transaksi stok
    public function create()
    {
        $products = Product::all();
        return view('admin.stock.create', compact('products'));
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

        // Simpan transaksi
        $transaction = StockTransaction::create($data);

        // Update stok produk
        $product = Product::find($data['product_id']);
        if ($data['type'] === 'masuk') {
            $product->increment('stock', $data['quantity']);
        } else {
            $product->decrement('stock', $data['quantity']);
        }

        return redirect()->route('admin.stock.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Edit transaksi stok
    public function edit(StockTransaction $stock)
    {
        $products = Product::all();
        return view('admin.stock.edit', compact('stock', 'products'));
    }

    // Update transaksi stok
    public function update(Request $request, StockTransaction $stock)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:masuk,keluar',
            'quantity'   => 'required|integer|min:1',
        ]);

        $data['user_id'] = auth()->id();

        // rollback stok lama dulu
        if ($stock->type === 'masuk') {
            $stock->product->decrement('stock', $stock->quantity);
        } else {
            $stock->product->increment('stock', $stock->quantity);
        }

        // update transaksi
        $stock->update($data);

        // update stok baru
        if ($data['type'] === 'masuk') {
            $stock->product->increment('stock', $data['quantity']);
        } else {
            $stock->product->decrement('stock', $data['quantity']);
        }

        return redirect()->route('admin.stock.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Hapus transaksi stok
    public function destroy(StockTransaction $stock)
    {
        // rollback stok sebelum hapus
        if ($stock->type === 'masuk') {
            $stock->product->decrement('stock', $stock->quantity);
        } else {
            $stock->product->increment('stock', $stock->quantity);
        }

        $stock->delete();

        return redirect()->route('admin.stock.index')->with('success', 'Transaksi berhasil dihapus.');
    }

   // Form Opname


public function opname()
{
    $products = Product::all();
    $opnames = StockOpname::with(['product','user'])->latest()->paginate(10);

    return view('admin.stock.opname', compact('products','opnames'));
}

public function storeOpname(Request $request)
{
    $request->validate([
        'product_id'  => 'required|exists:products,id',
        'real_stock'  => 'required|integer|min:0',
        'notes'       => 'nullable|string'
    ]);

    $product = Product::find($request->product_id);

    $opname = StockOpname::create([
        'product_id'   => $product->id,
        'user_id'      => auth()->id(),
        'system_stock' => $product->stock,
        'real_stock'   => $request->real_stock,
        'difference'   => $request->real_stock - $product->stock,
        'notes'        => $request->notes,
    ]);

    // update stok produk sesuai real_stock
    $product->update(['stock' => $request->real_stock]);

    return redirect()->route('admin.stock.opname')->with('success','Stok opname berhasil dicatat.');
}



}
