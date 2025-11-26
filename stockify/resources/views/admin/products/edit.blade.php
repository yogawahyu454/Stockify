@extends('layouts.admin')

@section('title','Edit Produk')

@section('content')
<div class="flex justify-center items-center min-h-[75vh]">
    <div class="w-full max-w-xl bg-white/10 backdrop-blur-md border border-gray-700 rounded-2xl shadow-lg p-8 hover:shadow-indigo-500/30 transition-all duration-500">

        {{-- Judul --}}
        <h1 class="text-2xl font-bold text-center text-white mb-6 flex items-center justify-center gap-2">
            ✏️ Edit Produk
        </h1>

        {{-- Error Validation --}}
        @if ($errors->any())
            <div class="mb-5 p-3 bg-red-500/20 border border-red-500/40 text-red-300 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Edit Produk --}}
        <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">🏷️ Nama Produk</label>
                <input type="text" name="name"
                       value="{{ old('name', $product->name) }}"
                       class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">📂 Kategori</label>
                <select name="category_id"
                        class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Stok --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">📦 Stok</label>
                <input type="number" name="stock"
                       value="{{ old('stock', $product->stock) }}"
                       class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            {{-- Harga --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">💰 Harga</label>
                <input type="text" name="price"
                       value="{{ old('price', $product->price) }}"
                       class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            {{-- Stok Minimum --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">⚠️ Stok Minimum</label>
                <input type="number" name="min_stock" id="min_stock"
                       value="{{ old('min_stock', $product->min_stock ?? 1) }}"
                       min="1" required
                       class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 bg-gray-700/80 hover:bg-gray-600 text-gray-100 rounded-lg shadow transition-all duration-300 hover:shadow-gray-400/30">
                    ⬅️ Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white font-semibold rounded-lg shadow-md hover:shadow-purple-500/30 transform hover:scale-105 transition-all duration-300">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
