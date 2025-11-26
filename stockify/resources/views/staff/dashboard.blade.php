@extends('layouts.staff')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-10">

    {{-- Barang Masuk --}}
    <div>
        <h2 class="text-xl font-semibold text-white mb-3">📥 Barang Masuk - Perlu Diperiksa</h2>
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
                                <form action="{{ route('staff.dashboard.check', $t->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded-lg shadow">
                                        ✅ Tandai Sudah Dicek
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-gray-400">Tidak ada barang masuk yang perlu diperiksa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Barang Keluar --}}
    <div>
        <h2 class="text-xl font-semibold text-white mb-3">📤 Barang Keluar - Perlu Disiapkan</h2>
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
                                <form action="{{ route('staff.dashboard.check', $t->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg shadow">
                                        🚚 Tandai Siap Dikirim
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-gray-400">Tidak ada barang keluar yang perlu disiapkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
