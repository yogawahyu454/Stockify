@extends('layouts.admin')

@section('title','Supplier')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            🚚 Daftar Supplier
        </h1>
        <a href="{{ route('admin.suppliers.create') }}"
           class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-green-500/40 transition-all duration-300 transform hover:scale-105">
            ➕ Tambah Supplier
        </a>
    </div>

    {{-- Tabel Supplier --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-xl shadow-lg p-4 hover:shadow-indigo-500/20 transition-all duration-500">
        <div class="overflow-x-auto rounded-lg">
            <table class="min-w-full text-gray-200 border-collapse">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white uppercase text-sm">
                    <tr>
                        <th class="p-3 text-left">🏷️ Nama</th>
                        <th class="p-3 text-left">📍 Alamat</th>
                        <th class="p-3 text-left">📞 Kontak</th>
                        <th class="p-3 text-left">⚙️ Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $s)
                    <tr class="border-b border-gray-700 hover:bg-white/5 transition-all duration-300">
                        <td class="p-3">{{ $s->name }}</td>
                        <td class="p-3 text-gray-300">{{ $s->address }}</td>
                        <td class="p-3 text-gray-300">{{ $s->contact }}</td>
                        <td class="p-3 space-x-3">
                            <a href="{{ route('admin.suppliers.edit', $s) }}"
                               class="text-blue-400 hover:text-blue-300 font-medium transition-all duration-200 hover:underline hover:drop-shadow-[0_0_4px_rgba(59,130,246,0.6)]">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('admin.suppliers.destroy', $s) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('🗑️ Yakin hapus supplier ini?')"
                                        class="text-red-400 hover:text-red-300 font-medium transition-all duration-200 hover:underline hover:drop-shadow-[0_0_4px_rgba(239,68,68,0.6)]">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-400 py-4">🙁 Belum ada supplier.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
