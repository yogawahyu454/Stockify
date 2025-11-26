@extends('layouts.manager')

@section('title','Detail Produk')

@section('content')

<div class="p-6 space-y-8">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            🏷️ Detail Produk
        </h1>
        <a href="{{ route('manager.products.index') }}" 
           class="bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-gray-100 px-4 py-2 rounded-lg shadow-lg transition-all duration-300 hover:shadow-purple-500/30 hover:scale-105 flex items-center gap-2">
           ⬅️ Kembali
        </a>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl p-8 hover:shadow-purple-500/30 transition duration-500">
        <h2 class="text-2xl font-bold mb-6 text-indigo-300">{{ $product->name }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            {{-- Info Utama --}}
            <div class="space-y-3 text-gray-200">
                <p><span class="font-semibold text-indigo-400">📂 Kategori:</span> {{ $product->category->name ?? '-' }}</p>
                <p>
                    <span class="font-semibold text-indigo-400">📦 Stok:</span> 
                    <span class="px-3 py-1 rounded-full text-sm font-semibold 
                        {{ $product->stock <= $product->min_stock 
                            ? 'bg-red-500/20 text-red-400 border border-red-400/40' 
                            : 'bg-green-500/20 text-green-400 border border-green-400/40' }}">
                        {{ $product->stock }}
                    </span>
                </p>
                <p><span class="font-semibold text-indigo-400">💰 Harga:</span> 
                    <span class="text-amber-400 font-semibold">Rp {{ number_format($product->price,0,',','.') }}</span>
                </p>
                <p><span class="font-semibold text-indigo-400">📉 Stok Minimum:</span> {{ $product->min_stock ?? '-' }}</p>
            </div>

            {{-- Info Meta --}}
            <div class="space-y-3 text-gray-200">
                <p>📅 <b class="text-indigo-400">Dibuat:</b> {{ $product->created_at->format('d M Y H:i') }}</p>
                <p>🕒 <b class="text-indigo-400">Update Terakhir:</b> {{ $product->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Animasi Glow Hover --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }
    .rounded-xl {
        border-radius: 1rem;
    }
    .bg-white\/10 {
        transition: all 0.4s ease;
    }
    .bg-white\/10:hover {
        box-shadow: 0 0 25px rgba(139,92,246,0.25);
        transform: translateY(-5px);
    }
</style>
@endsection
