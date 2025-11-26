@extends('layouts.staff')

@section('title', 'Stok Barang')

@section('content')
<div class="p-6 space-y-10">

    {{-- 🔹 Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            📦 Konfirmasi Stok Barang
        </h1>
        <span class="text-gray-400">Panel Staff Stockify</span>
    </div>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div id="toast-success"
             class="fixed top-6 right-6 flex items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow-lg dark:text-gray-400 dark:bg-gray-800"
             role="alert">
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                ✅
            </div>
            <div class="ml-3 text-sm font-semibold text-gray-900 dark:text-white">
                {{ session('success') }}
            </div>
            <button type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                    data-dismiss-target="#toast-success" aria-label="Close">
                ✖
            </button>
        </div>
    @endif

    {{-- 🔹 Tabel Barang Masuk --}}
    <div class="table-wrapper bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl overflow-hidden">
        <h2 class="text-lg font-bold text-gray-100 px-6 py-4 border-b border-gray-700 flex items-center gap-2">
            📥 Barang Masuk (Menunggu Konfirmasi)
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-green-600 to-emerald-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">🏷️ Produk</th>
                        <th class="p-3 text-left">📦 Jumlah</th>
                        <th class="p-3 text-left">👤 Pengguna</th>
                        <th class="p-3 text-left">📅 Tanggal</th>
                        <th class="p-3 text-center">⚙️ Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-200 divide-y divide-gray-700">
                    @forelse($incomingStocks as $item)
                        <tr class="hover:bg-white/10 transition duration-300">
                            <td class="p-3">{{ $item->product->name ?? '-' }}</td>
                            <td class="p-3 font-semibold text-gray-100">{{ $item->quantity }}</td>
                            <td class="p-3">{{ $item->user->name ?? 'Unknown' }}</td>
                            <td class="p-3 text-gray-400">{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td class="p-3 text-center">
                                <form action="{{ route('staff.stock.confirmIn', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg transition duration-300">
                                        ✅ Konfirmasi
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-4">🙁 Tidak ada barang masuk yang menunggu konfirmasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 🔹 Tabel Barang Keluar --}}
    <div class="table-wrapper bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl overflow-hidden">
        <h2 class="text-lg font-bold text-gray-100 px-6 py-4 border-b border-gray-700 flex items-center gap-2">
            📤 Barang Keluar (Menunggu Konfirmasi)
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-red-600 to-pink-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">🏷️ Produk</th>
                        <th class="p-3 text-left">📦 Jumlah</th>
                        <th class="p-3 text-left">👤 Pengguna</th>
                        <th class="p-3 text-left">📅 Tanggal</th>
                        <th class="p-3 text-center">⚙️ Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-200 divide-y divide-gray-700">
                    @forelse($outgoingStocks as $item)
                        <tr class="hover:bg-white/10 transition duration-300">
                            <td class="p-3">{{ $item->product->name ?? '-' }}</td>
                            <td class="p-3 font-semibold text-gray-100">{{ $item->quantity }}</td>
                            <td class="p-3">{{ $item->user->name ?? 'Unknown' }}</td>
                            <td class="p-3 text-gray-400">{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td class="p-3 text-center">
                                <form action="{{ route('staff.stock.confirmOut', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 rounded-lg transition duration-300">
                                        ✅ Konfirmasi
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-4">🙁 Tidak ada barang keluar yang menunggu konfirmasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- 🔹 Style tambahan --}}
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
</style>
@endsection
