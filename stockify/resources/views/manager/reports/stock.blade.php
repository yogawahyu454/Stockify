@extends('layouts.manager')

@section('title', 'Laporan Stok Barang')

@section('content')
<div class="p-6 space-y-8 text-gray-100">

    {{-- 🔹 Header --}}
    <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
        📦 Laporan Stok Barang
    </h1>

    {{-- 🔹 Filter Form --}}
    <form method="GET"
        class="bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-gray-700 shadow-lg flex flex-wrap gap-4 items-end">
        <div class="flex flex-col">
            <label class="font-semibold mb-1 text-gray-200">📂 Kategori</label>
            <select name="category"
                class="bg-gray-800/70 text-gray-100 border border-gray-700 rounded-lg px-3 py-2 w-56 focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col">
            <label class="font-semibold mb-1 text-gray-200">🗓️ Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                class="bg-gray-800/70 text-gray-100 border border-gray-700 rounded-lg px-3 py-2 w-48 focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="flex flex-col">
            <label class="font-semibold mb-1 text-gray-200">🗓️ Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                class="bg-gray-800/70 text-gray-100 border border-gray-700 rounded-lg px-3 py-2 w-48 focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="px-5 py-2 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold shadow-lg hover:scale-105 transition">
                🔍 Tampilkan
            </button>
            <a href="{{ route('manager.reports.stock') }}"
                class="px-5 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-100 transition">
                ♻️ Reset
            </a>
        </div>
    </form>

    {{-- 🔹 Table --}}
    <div
        class="bg-white/10 backdrop-blur-lg rounded-2xl border border-gray-700 shadow-xl overflow-hidden hover:shadow-indigo-500/30 transition-all duration-300">
        <table class="min-w-full text-sm">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">🏷️ Nama Produk</th>
                    <th class="px-4 py-3 text-left">📂 Kategori</th>
                    <th class="px-4 py-3 text-left">📦 Stok</th>
                    <th class="px-4 py-3 text-left">💰 Harga</th>
                    <th class="px-4 py-3 text-left">🗓️ Dibuat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700 text-gray-200">
                @forelse($products as $product)
                    <tr class="hover:bg-white/10 transition duration-300">
                        <td class="px-4 py-2">{{ $product->name }}</td>
                        <td class="px-4 py-2">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $product->stock < $product->min_stock ? 'bg-red-500/30 text-red-300' : 'bg-green-500/30 text-green-300' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-amber-400 font-semibold">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2">{{ $product->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-400">🙁 Tidak ada data untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- 🔹 Style Tambahan --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #0f172a, #0a0f1e);
        color: #e5e7eb;
    }

    select, input[type="date"] {
        transition: all 0.2s ease;
    }

    select:hover, input[type="date"]:hover {
        box-shadow: 0 0 10px rgba(139,92,246,0.3);
    }

    table:hover {
        box-shadow: 0 0 25px rgba(99,102,241,0.3);
    }
</style>
@endsection
