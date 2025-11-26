@extends('layouts.manager')

@section('title', 'Laporan Barang Masuk & Keluar')

@section('content')
<div class="p-6 space-y-8 text-gray-100">

    {{-- 🔹 Header --}}
    <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
        🔁 Laporan Barang Masuk & Keluar
    </h1>

    {{-- 🔹 Tabel Transaksi --}}
    <div
        class="bg-white/10 backdrop-blur-lg rounded-2xl border border-gray-700 shadow-xl overflow-hidden hover:shadow-emerald-400/30 transition-all duration-300">
        <table class="min-w-full text-sm">
            <thead class="bg-gradient-to-r from-emerald-500 to-cyan-600 text-white uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">🏷️ Produk</th>
                    <th class="px-4 py-3 text-left">🔄 Jenis</th>
                    <th class="px-4 py-3 text-left">🔢 Jumlah</th>
                    <th class="px-4 py-3 text-left">👤 Pengguna</th>
                    <th class="px-4 py-3 text-left">🗓️ Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700 text-gray-200">
                @forelse($transactions as $t)
                    <tr class="hover:bg-white/10 transition duration-300">
                        <td class="px-4 py-2">{{ $t->product->name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <span
                                class="px-3 py-1 text-xs font-medium rounded-full {{ $t->type == 'masuk' ? 'bg-green-500/30 text-green-300' : 'bg-red-500/30 text-red-300' }}">
                                {{ ucfirst($t->type) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 font-semibold">{{ $t->quantity }}</td>
                        <td class="px-4 py-2">{{ $t->user->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $t->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-400">🙁 Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 text-gray-400">
            {{ $transactions->links() }}
        </div>
    </div>

</div>

{{-- 🔹 Style Tambahan --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #0f172a, #0a0f1e);
        color: #e5e7eb;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        font-weight: 600;
        letter-spacing: 0.05em;
    }

    /* Hover glow lembut */
    table:hover {
        box-shadow: 0 0 25px rgba(16,185,129,0.25);
        transition: all 0.3s ease;
    }

    /* Tombol pagination */
    .p-4 nav div span,
    .p-4 nav div a {
        background: rgba(31,41,55,0.6);
        border: 1px solid rgba(75,85,99,0.5);
        color: #d1d5db;
        padding: 6px 10px;
        border-radius: 8px;
        transition: 0.2s;
    }

    .p-4 nav div a:hover {
        background: linear-gradient(90deg, rgba(52,211,153,0.3), rgba(34,211,238,0.3));
        box-shadow: 0 0 10px rgba(34,211,238,0.4);
    }
</style>
@endsection
