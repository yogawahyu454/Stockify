<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    $products = \App\Models\Product::with('category')->paginate(10); // ✅ bukan all()
    return view('admin.products.index', compact('products'));
}


    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success','Produk berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
    'name'       => 'required|string|max:255',
    'category_id'=> 'nullable|exists:categories,id',
    'stock'      => 'required|integer|min:0',
    'min_stock'  => 'required|integer|min:1',
    'price'      => 'required|numeric|min:0',
]);


        $product->update($data);
        return redirect()->route('admin.products.index')->with('success','Produk diperbarui');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Produk dihapus');
    }

    
}
