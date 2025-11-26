<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('manager.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['category','transactions.user']);
        return view('manager.products.show', compact('product'));
    }
}
