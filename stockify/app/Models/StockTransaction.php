<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'quantity',
        'status',
        'confirmed_by',
        'confirmed_at',
        'notes',
    ];

    protected $dates = ['confirmed_at', 'created_at', 'updated_at'];

    // Relasi ke produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke user yang membuat transaksi (admin/manager)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke staff yang mengonfirmasi
    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
