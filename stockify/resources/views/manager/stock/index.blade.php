@extends('layouts.manager')

@section('title', 'Manajemen Stok')

@section('content')
<div class="p-6 space-y-8">

    {{-- 🔹 Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            📦 Manajemen Stok
        </h1>
        <div class="flex space-x-3">
            <a href="{{ route('manager.stock.create') }}"
               class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white px-4 py-2 rounded-lg shadow-lg transition-all duration-300 hover:shadow-emerald-500/40 hover:scale-105">
               ➕ Tambah Transaksi
            </a>
            <a href="{{ route('manager.stock.opname') }}"
               class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-400 hover:to-indigo-500 text-white px-4 py-2 rounded-lg shadow-lg transition-all duration-300 hover:shadow-indigo-500/40 hover:scale-105">
               📊 Stock Opname
            </a>
        </div>
    </div>

    {{-- 🔹 Tabel Transaksi --}}
    <div class="table-wrapper bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl overflow-hidden">
        <h2 class="text-lg font-bold text-gray-100 px-6 py-4 border-b border-gray-700 flex items-center gap-2">
            📋 Data Transaksi Stok
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">🏷️ Produk</th>
                        <th class="p-3 text-left">🔁 Jenis</th>
                        <th class="p-3 text-left">📦 Jumlah</th>
                        <th class="p-3 text-left">👤 Pengguna</th>
                        <th class="p-3 text-left">📅 Tanggal</th>
                    </tr>
                </thead>
                <tbody class="text-gray-200 divide-y divide-gray-700">
                    @forelse($transactions as $t)
                    <tr class="hover:bg-white/10 transition duration-300">
                        <td class="p-3">{{ $t->product->name ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-3 py-1 text-xs rounded-full font-semibold 
                                {{ $t->type == 'masuk' 
                                    ? 'bg-green-500/20 text-green-400 border border-green-400/40' 
                                    : 'bg-red-500/20 text-red-400 border border-red-400/40' }}">
                                {{ ucfirst($t->type) }}
                            </span>
                        </td>
                        <td class="p-3 font-semibold text-gray-100">{{ $t->quantity }}</td>
                        <td class="p-3">{{ $t->user->name ?? 'Unknown' }}</td>
                        <td class="p-3 text-gray-400">{{ $t->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-400 py-4">🙁 Belum ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- 🔹 Style --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }
    .table-wrapper::-webkit-scrollbar { height: 6px; }
    .table-wrapper::-webkit-scrollbar-thumb {
        background: rgba(156,163,175,0.5);
        border-radius: 9999px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table:hover {
        box-shadow: 0 0 25px rgba(139,92,246,0.25);
        transition: all 0.4s ease;
    }
</style>
@endsection
