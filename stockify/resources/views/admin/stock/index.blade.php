@extends('layouts.admin')

@section('title', 'Stok')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            📦 Manajemen Stok
        </h1>
        <div class="flex space-x-3">
            <a href="{{ route('admin.stock.create') }}" 
               class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-400 hover:to-green-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 transition-all duration-300 hover:shadow-emerald-500/40 hover:scale-105">
               ➕ Tambah Stok
            </a>
            <a href="{{ route('admin.stock.opname') }}" 
               class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-400 hover:to-indigo-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 transition-all duration-300 hover:shadow-indigo-500/40 hover:scale-105">
               📊 Stock Opname
            </a>
        </div>
    </div>

    {{-- Tabel Data Stok --}}
    <div class="table-wrapper bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl overflow-hidden">
        <h2 class="text-lg font-semibold mb-4 text-gray-100 px-6 pt-6">📋 Data Transaksi Stok</h2>
        <div class="overflow-x-auto px-4 pb-6">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                    <tr>
                        <th class="px-4 py-2 text-left">🏷️ Produk</th>
                        <th class="px-4 py-2 text-left">🔄 Jenis</th>
                        <th class="px-4 py-2 text-left">📦 Jumlah</th>
                        <th class="px-4 py-2 text-left">👤 Pengguna</th>
                        <th class="px-4 py-2 text-left">🕒 Tanggal</th>
                        <th class="px-4 py-2 text-center">⚙️ Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-200 divide-y divide-gray-700">
                    @forelse($transactions as $t)
                    <tr class="hover:bg-white/10 transition duration-300">
                        <td class="px-4 py-2">{{ $t->product->name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <span class="badge {{ $t->type == 'masuk' ? 'success' : 'danger' }}">
                                {{ $t->type == 'masuk' ? ' Masuk' : ' Keluar' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-amber-400 font-semibold">{{ $t->quantity }}</td>
                        <td class="px-4 py-2">{{ $t->user->name ?? 'Unknown' }}</td>
                        <td class="px-4 py-2">{{ $t->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="{{ route('admin.stock.edit', $t->id) }}" 
                               class="text-indigo-400 hover:text-indigo-300 hover:underline transition">✏️ Edit</a> 
                            <form action="{{ route('admin.stock.destroy', $t->id) }}" 
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="text-red-400 hover:text-red-300 hover:underline transition"
                                    onclick="return confirm('🗑️ Hapus transaksi ini?')">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-400">
                            🙁 Belum ada data stok.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    .table-wrapper::-webkit-scrollbar {
        height: 6px;
    }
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
    .badge {
        padding: 4px 10px;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    .badge.success {
        background: rgba(34,197,94,0.2);
        color: #4ade80;
        box-shadow: 0 0 10px rgba(34,197,94,0.3);
    }
    .badge.danger {
        background: rgba(239,68,68,0.2);
        color: #f87171;
        box-shadow: 0 0 10px rgba(239,68,68,0.3);
    }
</style>
@endsection
