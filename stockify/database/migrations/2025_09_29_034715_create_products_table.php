<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();                            // primary key
            $table->string('name');                  // nama produk
            $table->string('category')->nullable();  // kategori sebagai teks biasa
            $table->integer('stock')->default(0);    // jumlah stok
            $table->decimal('price', 12, 2);         // harga produk
            $table->timestamps();                    // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
