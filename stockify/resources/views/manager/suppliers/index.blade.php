@extends('layouts.manager')

@section('title', 'Daftar Supplier')

@section('content')
<div class="p-6 space-y-8">

    {{-- 🔹 Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            🏭 Daftar Supplier
        </h1>
    </div>

    {{-- 🔹 Tabel Supplier --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-2xl shadow-xl hover:shadow-indigo-500/30 transition-all overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white uppercase">
                <tr>
                    <th class="p-3 text-left">🏷️ Nama</th>
                    <th class="p-3 text-left">📞 Kontak</th>
                    <th class="p-3 text-left">📍 Alamat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700 text-gray-200">
                @forelse($suppliers as $s)
                    <tr class="hover:bg-white/10 transition duration-300">
                        <td class="p-3 font-semibold text-indigo-300">{{ $s->name }}</td>
                        <td class="p-3 text-gray-300">{{ $s->contact ?? '-' }}</td>
                        <td class="p-3 text-gray-400">{{ $s->address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-gray-500 py-4">🙁 Belum ada supplier.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 🔹 Pagination --}}
    <div class="mt-6 text-gray-300">
        {{ $suppliers->links() }}
    </div>

</div>

{{-- 🔹 CSS Kustom --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th, td {
        transition: all 0.3s ease;
    }

    tr:hover td {
        color: #e0e7ff;
        text-shadow: 0 0 8px rgba(168,85,247,0.5);
    }

    /* Scrollbar custom */
    ::-webkit-scrollbar {
        height: 6px;
        width: 6px;
    }
    ::-webkit-scrollbar-thumb {
        background: rgba(139,92,246,0.4);
        border-radius: 9999px;
    }
</style>
@endsection
