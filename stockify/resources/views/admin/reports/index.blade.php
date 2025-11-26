@extends('layouts.admin')

@section('title','Laporan')

@section('content')
<div class="p-6 space-y-8 text-gray-200">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-white">
            📊 Laporan Stok & Transaksi
        </h1>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-xl p-6 shadow-xl">
        <h2 class="text-lg font-semibold mb-4 text-purple-300 flex items-center gap-2">
            🔍 Filter Laporan
        </h2>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm mb-1 text-gray-400">Dari Tanggal</label>
                <input type="date" name="date_start" value="{{ request('date_start') }}"
                       class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm mb-1 text-gray-400">Sampai Tanggal</label>
                <input type="date" name="date_end" value="{{ request('date_end') }}"
                       class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm mb-1 text-gray-400">Kategori</label>
                <select name="category_id"
                        class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1 text-gray-400">Jenis</label>
                <select name="type"
                        class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua</option>
                    <option value="masuk" {{ request('type')=='masuk' ? 'selected':'' }}>Masuk</option>
                    <option value="keluar" {{ request('type')=='keluar' ? 'selected':'' }}>Keluar</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit"
                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-semibold py-2 rounded-lg shadow-lg transition-all duration-300 hover:shadow-purple-500/30">
                    🔎 Tampilkan
                </button>
            </div>
        </form>
    </div>

    {{-- Grafik Line --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-semibold mb-4 text-purple-300 flex items-center gap-2">
            📈 Grafik Transaksi Stok
        </h2>
        <canvas id="reportChart" height="100"></canvas>
    </div>

    {{-- Tabel Data --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-semibold mb-4 text-purple-300 flex items-center gap-2">
            📋 Detail Transaksi
        </h2>

        <div class="overflow-y-auto max-h-[450px] rounded-lg border border-gray-800">
            <table class="min-w-full border-collapse text-gray-100">
                <thead class="bg-gradient-to-r from-purple-700 to-indigo-700 sticky top-0 z-10 text-sm uppercase">
                    <tr>
                        <th class="p-3 text-left">Produk</th>
                        <th class="p-3 text-left">Jenis</th>
                        <th class="p-3 text-left">Jumlah</th>
                        <th class="p-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                    <tr class="border-b border-gray-800 hover:bg-white/5 transition">
                        <td class="p-3">{{ $t->product->name ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $t->type === 'masuk'
                                    ? 'bg-green-500/20 text-green-400'
                                    : 'bg-red-500/20 text-red-400' }}">
                                {{ ucfirst($t->type) }}
                            </span>
                        </td>
                        <td class="p-3 font-semibold text-yellow-300">{{ $t->quantity }}</td>
                        <td class="p-3 text-gray-400">{{ $t->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-500 py-4">Tidak ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script Chart.js --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('reportChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chart['labels']),
        datasets: [
            {
                label: 'Stok Masuk',
                data: @json($chart['masuk']),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,0.2)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Stok Keluar',
                data: @json($chart['keluar']),
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,0.2)',
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#e5e7eb' } },
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { color: '#d1d5db' },
                grid: { color: 'rgba(255,255,255,0.05)' }
            },
            x: {
                ticks: { color: '#d1d5db' },
                grid: { color: 'rgba(255,255,255,0.05)' }
            }
        }
    }
});
</script>
@endpush
@endsection
