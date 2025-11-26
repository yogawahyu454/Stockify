<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // tambahkan min_stock agar bisa diisi
    protected $fillable = [
        'name',
        'category_id',
        'stock',
        'min_stock',
        'price'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function opnames()
    {
        return $this->hasMany(\App\Models\StockOpname::class);
    }

    public function transactions()
    {
        return $this->hasMany(\App\Models\StockTransaction::class);
    }
}
