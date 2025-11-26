@extends('layouts.manager')

@section('title','Stock Opname')

@section('content')
<div class="p-6 space-y-8">

    {{-- 🔹 Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            📊 Stock Opname
        </h1>
    </div>

    {{-- 🔹 Form Input --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-2xl p-8 shadow-xl hover:shadow-purple-500/20 transition">
        <h2 class="text-lg font-bold text-purple-400 mb-4 flex items-center gap-2">
            ➕ Catat Stock Opname
        </h2>

        <form action="{{ route('manager.stock.opname.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Produk --}}
            <div>
                <label class="block mb-2 font-semibold text-gray-300">📦 Pilih Produk</label>
                <select name="product_id"
                    class="w-full border border-gray-600 bg-gray-900/60 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (Stok Sistem: {{ $p->stock }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Stok Asli --}}
            <div>
                <label class="block mb-2 font-semibold text-gray-300">🔢 Stok Asli</label>
                <input type="number" name="real_stock" min="0" required
                    class="w-full border border-gray-600 bg-gray-900/60 text-gray-100 rounded-lg px-3 py-2 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all"
                    placeholder="Masukkan stok hasil pengecekan">
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block mb-2 font-semibold text-gray-300">📝 Catatan</label>
                <textarea name="notes" rows="2"
                    class="w-full border border-gray-600 bg-gray-900/60 text-gray-100 rounded-lg px-3 py-2 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all"
                    placeholder="Tambahkan catatan (opsional)..."></textarea>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4">
                <button type="reset"
                    class="px-5 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-200 shadow hover:shadow-gray-500/20 transition-all">
                    🔄 Reset
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-indigo-500 text-white font-semibold shadow-lg hover:from-purple-600 hover:to-indigo-600 hover:shadow-purple-500/40 transform hover:scale-105 transition-all duration-300">
                    💾 Simpan
                </button>
            </div>
        </form>
    </div>

    {{-- 🔹 Riwayat Opname --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-2xl p-8 shadow-xl hover:shadow-indigo-500/20 transition">
        <h2 class="text-lg font-bold text-indigo-400 mb-4 flex items-center gap-2">
            📋 Riwayat Stock Opname
        </h2>

        <div class="overflow-x-auto rounded-lg border border-gray-700/50">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">🏷️ Produk</th>
                        <th class="p-3 text-left">📊 Sistem</th>
                        <th class="p-3 text-left">📦 Real</th>
                        <th class="p-3 text-left">📉 Selisih</th>
                        <th class="p-3 text-left">👤 Petugas</th>
                        <th class="p-3 text-left">🕒 Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-gray-200">
                    @forelse($opnames as $o)
                        <tr class="hover:bg-white/10 transition duration-300">
                            <td class="p-3">{{ $o->product->name }}</td>
                            <td class="p-3">{{ $o->system_stock }}</td>
                            <td class="p-3">{{ $o->real_stock }}</td>
                            <td class="p-3 font-semibold 
                                {{ $o->difference < 0 ? 'text-red-400' : 'text-green-400' }}">
                                {{ $o->difference }}
                            </td>
                            <td class="p-3">{{ $o->user->name ?? '-' }}</td>
                            <td class="p-3 text-gray-400">{{ $o->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500">🙁 Belum ada data opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-gray-300">
            {{ $opnames->links() }}
        </div>
    </div>

</div>

{{-- 🔹 Custom CSS --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    select, input, textarea {
        transition: all 0.3s ease;
    }

    select:hover, input:hover, textarea:hover {
        box-shadow: 0 0 15px rgba(147, 51, 234, 0.3);
    }
</style>
@endsection
