@extends('layouts.manager')

@section('title', 'Tambah Transaksi Stok')

@section('content')
<div class="max-w-2xl mx-auto bg-white/10 backdrop-blur-md p-8 rounded-2xl shadow-xl border border-gray-700 text-gray-200">

    {{-- 🔹 Header --}}
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold flex items-center gap-2 text-white">
            <span class="text-purple-400 text-3xl">➕</span> Tambah Transaksi
        </h2>
        <a href="{{ route('manager.stock.index') }}" 
           class="px-4 py-2 text-sm rounded-lg bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-gray-200 transition-all shadow hover:shadow-purple-500/30 hover:scale-105">
           ⬅ Kembali
        </a>
    </div>

    {{-- 🔹 Form --}}
    <form action="{{ route('manager.stock.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Produk --}}
        <div>
            <label class="block mb-2 font-semibold text-gray-300">📦 Pilih Produk</label>
            <select name="product_id" 
                class="w-full border border-gray-600 bg-gray-900/60 rounded-lg px-3 py-2 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                @endforeach
            </select>
        </div>

        {{-- Jenis Transaksi --}}
        <div>
            <label class="block mb-2 font-semibold text-gray-300">🔄 Jenis Transaksi</label>
            <select name="type" 
                class="w-full border border-gray-600 bg-gray-900/60 rounded-lg px-3 py-2 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">
                <option value="masuk">Barang Masuk</option>
                <option value="keluar">Barang Keluar</option>
            </select>
        </div>

        {{-- Jumlah --}}
        <div>
            <label class="block mb-2 font-semibold text-gray-300">🔢 Jumlah</label>
            <input type="number" name="quantity" min="1" required
                class="w-full border border-gray-600 bg-gray-900/60 rounded-lg px-3 py-2 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all" 
                placeholder="Masukkan jumlah">
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3 pt-6">
            <a href="{{ route('manager.stock.index') }}" 
               class="px-5 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-200 transition-all shadow hover:shadow-gray-500/20">
                Batal
            </a>
            <button type="submit" 
                class="px-5 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-indigo-500 text-white font-semibold shadow-lg hover:from-purple-600 hover:to-indigo-600 hover:shadow-purple-500/40 transform hover:scale-105 transition-all duration-300">
                💾 Simpan
            </button>
        </div>
    </form>
</div>

{{-- 🔹 Style tambahan --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }

    select, input {
        transition: all 0.3s ease;
    }

    select:hover, input:hover {
        box-shadow: 0 0 15px rgba(147, 51, 234, 0.3);
    }
</style>
@endsection
