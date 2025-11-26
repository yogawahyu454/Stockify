@extends('layouts.staff')
@section('title', 'Konfirmasi Stok')

@section('content')
<div class="space-y-10">

    {{-- Konfirmasi Barang Masuk --}}
    <div>
        <h2 class="text-xl font-semibold text-white mb-3">📥 Konfirmasi Penerimaan Barang</h2>
        <div class="overflow-x-auto bg-white/10 rounded-xl border border-gray-700 shadow-lg">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-green-600 to-emerald-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">Produk</th>
                        <th class="p-3 text-left">Jumlah</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300 divide-y divide-gray-700">
                    @forelse($incoming as $t)
                        <tr class="hover:bg-white/5 transition">
                            <td class="p-3">{{ $t->product->name ?? '-' }}</td>
                            <td class="p-3">{{ $t->quantity }}</td>
                            <td class="p-3 text-gray-400">{{ $t->created_at->format('d M Y H:i') }}</td>
                            <td class="p-3">
                                <form action="{{ route('staff.stock.confirm', $t->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded-lg shadow">
                                        ✅ Konfirmasi Barang Masuk
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-gray-400">Belum ada barang masuk untuk dikonfirmasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Konfirmasi Barang Keluar --}}
    <div>
        <h2 class="text-xl font-semibold text-white mb-3">📤 Konfirmasi Pengeluaran Barang</h2>
        <div class="overflow-x-auto bg-white/10 rounded-xl border border-gray-700 shadow-lg">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-red-600 to-rose-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">Produk</th>
                        <th class="p-3 text-left">Jumlah</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300 divide-y divide-gray-700">
                    @forelse($outgoing as $t)
                        <tr class="hover:bg-white/5 transition">
                            <td class="p-3">{{ $t->product->name ?? '-' }}</td>
                            <td class="p-3">{{ $t->quantity }}</td>
                            <td class="p-3 text-gray-400">{{ $t->created_at->format('d M Y H:i') }}</td>
                            <td class="p-3">
                                <form action="{{ route('staff.stock.confirm', $t->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg shadow">
                                        🚚 Konfirmasi Barang Keluar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-gray-400">Belum ada barang keluar untuk dikonfirmasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
