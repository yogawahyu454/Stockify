@extends('layouts.manager')

@section('title','Produk')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            🛒 Daftar Produk
        </h1>
    </div>

    {{-- Table Produk --}}
    <div class="table-wrapper bg-white/10 backdrop-blur-md rounded-xl border border-gray-700 shadow-xl overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                <tr>
                    <th class="p-3 text-left">🏷️ Nama</th>
                    <th class="p-3 text-left">📂 Kategori</th>
                    <th class="p-3 text-left">📦 Stok</th>
                    <th class="p-3 text-left">💰 Harga</th>
                    <th class="p-3 text-center">ℹ️ Detail</th>
                </tr>
            </thead>
            <tbody class="text-gray-200 divide-y divide-gray-700">
                @forelse($products as $p)
                <tr class="hover:bg-white/10 transition duration-300">
                    <td class="p-3 font-medium">{{ $p->name }}</td>
                    <td class="p-3">{{ $p->category->name ?? '-' }}</td>
                    
                    {{-- Stok + Status --}}
                    <td class="p-3 flex items-center gap-2">
                        {{ $p->stock }}
                        @if($p->stock <= $p->min_stock)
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

                    {{-- Harga --}}
                    <td class="p-3 text-amber-400 font-semibold">
                        Rp {{ number_format($p->price,0,',','.') }}
                    </td>

                    {{-- Detail --}}
                    <td class="p-3 text-center">
                        <a href="{{ route('manager.products.show', $p) }}" 
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-400 hover:to-indigo-500 text-white shadow-md transition-all duration-300 hover:shadow-indigo-500/40 hover:scale-105">
                            🔍 Lihat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-gray-400 py-4">🙁 Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 text-gray-300">
        {{ $products->links() }}
    </div>
</div>

{{-- Custom CSS --}}
<style>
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

{{-- Tooltip --}}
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
