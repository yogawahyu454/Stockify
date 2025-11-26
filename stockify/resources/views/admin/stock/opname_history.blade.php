@extends('layouts.admin')

@section('title','Riwayat Stock Opname')

@section('content')
<div class="p-6">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">🕒 Riwayat Stock Opname</h1>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="p-3 text-left">📦 Produk</th>
                        <th class="p-3 text-left">📊 Jumlah (Opname)</th>
                        <th class="p-3 text-left">👤 Dilakukan Oleh</th>
                        <th class="p-3 text-left">⏰ Tanggal</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse($opnames as $opname)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $opname->product->name ?? '-' }}</td>
                            <td class="p-3">
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                                    {{ $opname->quantity }}
                                </span>
                            </td>
                            <td class="p-3">{{ $opname->user->name ?? 'Unknown' }}</td>
                            <td class="p-3">{{ $opname->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-gray-500 py-4">🙁 Belum ada data opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $opnames->links() }}
        </div>
    </div>
</div>
@endsection
