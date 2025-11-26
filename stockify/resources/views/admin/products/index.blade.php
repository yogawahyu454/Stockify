@extends('layouts.admin')

@section('title','Produk')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            🛒 Manajemen Produk
        </h1>
        <a href="{{ route('admin.products.create') }}"
           class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white px-4 py-2 rounded-lg shadow-lg transition-all duration-300 hover:shadow-emerald-500/40 hover:scale-105">
            ➕ Tambah Produk
        </a>
    </div>

    {{-- Table Produk --}}
    <div class="table-wrapper bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                <tr>
                    <th class="p-3 text-left">🏷️ Nama</th>
                    <th class="p-3 text-left">📂 Kategori</th>
                    <th class="p-3 text-left">📦 Stok</th>
                    <th class="p-3 text-left">📉 Min. Stok</th>
                    <th class="p-3 text-left">💰 Harga</th>
                    <th class="p-3 text-left">⚙️ Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-200 divide-y divide-gray-700">
                @forelse($products as $p)
                <tr class="hover:bg-white/10 transition duration-300">
                    <td class="p-3"> {{ $p->name }}</td>
                    <td class="p-3"> {{ $p->category->name ?? '-' }}</td>
                    
                    {{-- Stok + Alert --}}
                    <td class="p-3 flex items-center gap-2">
                        {{ $p->stock }}
                        @if($p->stock < $p->min_stock)
                            <span 
                                class="animate-pulse text-red-400 font-bold cursor-pointer"
                                data-tippy-content="⚠️ Stok kurang dari minimum! ({{ $p->min_stock }})">
                                🚨
                            </span>
                        @else
                            <span 
                                class="text-emerald-400 cursor-pointer"
                                data-tippy-content="✅ Stok aman">
                                ✔️
                            </span>
                        @endif
                    </td>

                    {{-- Min Stok --}}
                    <td class="p-3 text-gray-300"> {{ $p->min_stock }}</td>

                    {{-- Harga --}}
                    <td class="p-3 text-amber-400 font-semibold"> Rp {{ number_format($p->price,0,',','.') }}</td>

                    {{-- Aksi --}}
                    <td class="p-3 space-x-3">
                        <a href="{{ route('admin.products.edit', $p) }}"
                           class="text-indigo-400 hover:text-indigo-300 hover:underline transition">✏️ Edit</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 hover:underline transition"
                                    onclick="return confirm('🗑️ Yakin hapus produk ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-400 py-4">🙁 Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 text-gray-300">
        {{ $products->links() }}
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
</style>
@endsection

@section('scripts')
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        tippy('[data-tippy-content]', {
            animation: 'scale',
            theme: 'light',
            placement: 'top',
        });
    });
</script>
@endsection
