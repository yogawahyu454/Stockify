@extends('layouts.admin')

@section('title','Edit Stok')

@section('content')
<div class="flex justify-center items-center min-h-[70vh]">
    <div class="w-full max-w-xl bg-white/10 backdrop-blur-md border border-gray-700 p-6 rounded-2xl shadow-xl hover:shadow-purple-500/30 transition-all duration-500">

        {{-- Judul --}}
        <h1 class="text-2xl font-bold text-center text-white mb-6 flex items-center justify-center gap-2">
            ✏️ Edit Transaksi Stok
        </h1>

        {{-- Notifikasi error --}}
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-500/20 text-red-300 border border-red-500/40 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Edit --}}
        <form action="{{ route('admin.stock.update', $stock->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Produk --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">📦 Produk</label>
                <select name="product_id"
                        class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ $stock->product_id == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Jenis Transaksi --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">🔄 Jenis Transaksi</label>
                <select name="type"
                        class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="masuk" {{ $stock->type == 'masuk' ? 'selected' : '' }}>⬆️ Stok Masuk</option>
                    <option value="keluar" {{ $stock->type == 'keluar' ? 'selected' : '' }}>⬇️ Stok Keluar</option>
                </select>
            </div>

            {{-- Jumlah --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">🔢 Jumlah</label>
                <input type="number" name="quantity" value="{{ $stock->quantity }}"
                       class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       placeholder="Masukkan jumlah stok">
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.stock.index') }}"
                   class="bg-gray-700/80 hover:bg-gray-600 text-gray-100 px-4 py-2 rounded-lg shadow transition-all duration-300 hover:shadow-gray-500/30 flex items-center gap-1">
                    ⬅️ Batal
                </a>
                <button type="submit"
                        class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white font-semibold px-5 py-2 rounded-lg shadow-md hover:shadow-purple-500/30 transform hover:scale-105 transition-all duration-300">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Efek glow halus */
    .w-full.max-w-xl:hover {
        box-shadow: 0 0 35px rgba(139, 92, 246, 0.25);
        transition: all 0.4s ease;
    }
</style>
@endsection
