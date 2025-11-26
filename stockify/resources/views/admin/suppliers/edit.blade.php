@extends('layouts.admin')

@section('title','Edit Supplier')

@section('content')
<div class="flex justify-center items-center min-h-[80vh]">
    <div class="w-full max-w-md bg-white/10 backdrop-blur-md border border-gray-700 p-6 rounded-2xl shadow-xl hover:shadow-indigo-500/20 transition-all duration-500">
        
        <h1 class="text-2xl font-bold text-center text-white mb-6">
            ✏️ Edit Supplier
        </h1>

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-500/20 border border-red-500 text-red-300 rounded-lg">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">🏷️ Nama</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}"
                       class="w-full bg-gray-900/60 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400 outline-none transition-all"
                       required>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">📍 Alamat</label>
                <textarea name="address" rows="3"
                          class="w-full bg-gray-900/60 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400 outline-none transition-all"
                          required>{{ old('address', $supplier->address) }}</textarea>
            </div>

            {{-- Kontak --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">📞 Kontak</label>
                <input type="text" name="contact" value="{{ old('contact', $supplier->contact) }}"
                       class="w-full bg-gray-900/60 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400 outline-none transition-all"
                       required>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between pt-3">
                <a href="{{ route('admin.suppliers.index') }}"
                   class="px-4 py-2 rounded-lg bg-gray-700/60 text-gray-300 hover:bg-gray-600 transition-all duration-200">
                    ⬅️ Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-white font-medium bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 shadow-md hover:shadow-purple-500/30 transition-all duration-300">
                    💾 Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
