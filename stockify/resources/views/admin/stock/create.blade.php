@extends('layouts.admin')

@section('title','Tambah Transaksi')

@section('content')
<div class="flex justify-center items-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white/10 backdrop-blur-md border border-gray-700 p-6 rounded-2xl shadow-xl hover:shadow-indigo-500/30 transition-all duration-500">

        {{-- Judul --}}
        <h1 class="text-2xl font-bold text-center text-white mb-6 flex items-center justify-center gap-2">
            ➕ Tambah Transaksi Baru
        </h1>

        {{-- Form Transaksi --}}
        <form action="{{ route('admin.stock.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Produk --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">Produk</label>
                <select name="product_id"
                        class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Jenis --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">Jenis Transaksi</label>
                <select name="type"
                        class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="masuk">⬆️ Masuk</option>
                    <option value="keluar">⬇️ Keluar</option>
                </select>
            </div>

            {{-- Qty --}}
            <div>
                <label class="block text-gray-300 mb-1 font-medium">Jumlah</label>
                <input type="number" name="quantity"
                       class="w-full bg-gray-900/70 border border-gray-700 rounded-lg text-gray-200 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       placeholder="Masukkan jumlah" required>
            </div>

            {{-- Tombol Simpan --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white font-semibold px-5 py-2 rounded-lg shadow-md hover:shadow-purple-500/30 transform hover:scale-105 transition-all duration-300">
                    💾 Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Glow animation untuk form */
    .w-full.max-w-md:hover {
        box-shadow: 0 0 30px rgba(139, 92, 246, 0.25);
        transition: all 0.4s ease;
    }
</style>
@endsection
