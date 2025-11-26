@extends('layouts.admin')

@section('title','Stok Opname')

@section('content')
<div class="p-6 space-y-8">

    {{-- Form Tambah Opname --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 shadow-xl rounded-xl p-6 hover:shadow-indigo-500/20 transition-all duration-500">
        <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">➕ Tambah Stok Opname</h2>

        <form action="{{ route('admin.stock.opname.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1 text-gray-300 font-medium">Produk</label>
                <select name="product_id" class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 p-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (Stok Sistem: {{ $p->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 text-gray-300 font-medium">Stok Aktual</label>
                <input type="number" name="real_stock" class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 p-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none" required>
            </div>

            <div>
                <label class="block mb-1 text-gray-300 font-medium">Catatan</label>
                <textarea name="notes" class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 p-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
            </div>

            <button class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-400 hover:to-indigo-500 text-white px-6 py-2 rounded-lg shadow-lg hover:shadow-indigo-500/40 transition-all duration-300 hover:scale-105">
                💾 Simpan
            </button>
        </form>
    </div>

    {{-- Riwayat Opname --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 shadow-xl rounded-xl p-6 hover:shadow-indigo-500/20 transition-all duration-500">
        <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">📜 Riwayat Stok Opname</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-sm text-gray-200">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                    <tr>
                        <th class="p-3 text-left">Produk</th>
                        <th class="p-3 text-left">Stok Sistem</th>
                        <th class="p-3 text-left">Stok Aktual</th>
                        <th class="p-3 text-left">Selisih</th>
                        <th class="p-3 text-left">Petugas</th>
                        <th class="p-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($opnames as $o)
                        <tr class="hover:bg-white/10 transition duration-300">
                            <td class="p-3">{{ $o->product->name }}</td>
                            <td class="p-3">{{ $o->system_stock }}</td>
                            <td class="p-3">{{ $o->real_stock }}</td>
                            <td class="p-3 font-semibold {{ $o->difference < 0 ? 'text-red-400' : 'text-green-400' }}">
                                {{ $o->difference > 0 ? '+' : '' }}{{ $o->difference }}
                            </td>
                            <td class="p-3">{{ $o->user->name ?? 'Unknown' }}</td>
                            <td class="p-3">{{ $o->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-400">Belum ada data opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-gray-400">
            {{ $opnames->links() }}
        </div>
    </div>

</div>

<style>
    table:hover {
        box-shadow: 0 0 25px rgba(139,92,246,0.25);
        transition: all 0.4s ease;
    }
</style>
@endsection
