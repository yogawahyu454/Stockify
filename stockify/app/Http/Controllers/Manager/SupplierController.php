<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Supplier;

class SupplierController extends Controller
{
    // Daftar supplier (read-only untuk manager)
    public function index()
    {
        $suppliers = Supplier::paginate(10); // pagination
        return view('manager.suppliers.index', compact('suppliers'));
    }
}
