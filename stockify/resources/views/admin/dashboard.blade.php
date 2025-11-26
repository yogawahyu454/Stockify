@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="p-6 space-y-8">

{{-- 🔹 Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    {{-- Total Produk --}}
    <div class="dashboard-card bg-gradient-to-br from-blue-400 to-blue-600 text-white p-6 rounded-xl shadow-lg" style="--glow: rgba(59,130,246,0.6)">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold">Total Produk</h2>
                <p class="text-3xl font-bold">{{ $totalProducts }}</p>
            </div>
            <div class="text-4xl">📦</div>
        </div>
    </div>

    {{-- Total Supplier --}}
    <div class="dashboard-card bg-gradient-to-br from-green-400 to-lime-500 text-white p-6 rounded-xl shadow-lg" style="--glow: rgba(34,197,94,0.6)">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold">Total Supplier</h2>
                <p class="text-3xl font-bold">{{ $totalSuppliers }}</p>
            </div>
            <div class="text-4xl">🏭</div>
        </div>
    </div>

    {{-- Total User --}}
    <div class="dashboard-card bg-gradient-to-br from-purple-500 to-pink-500 text-white p-6 rounded-xl shadow-lg" style="--glow: rgba(168,85,247,0.6)">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold">Total User</h2>
                <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            </div>
            <div class="text-4xl">👤</div>
        </div>
    </div>

    {{-- Transaksi Hari Ini --}}
    <div class="dashboard-card bg-gradient-to-br from-red-500 to-orange-400 text-white p-6 rounded-xl shadow-lg" style="--glow: rgba(239,68,68,0.6)">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold">Transaksi Hari Ini</h2>
                <p class="text-sm">Masuk: <b>{{ $todayIn }}</b></p>
                <p class="text-sm">Keluar: <b>{{ $todayOut }}</b></p>
            </div>
            <div class="text-4xl">📊</div>
        </div>
    </div>
</div>

{{-- 🔹 Grafik Stok Barang --}}
<div class="bg-panel rounded-xl p-6 shadow-xl border border-gray-700/50">
    <h2 class="text-lg font-bold text-gray-100 mb-4">📈 Grafik Stok Barang</h2>

    @if(count($chartLabels) > 0)
        <canvas id="stockChart" height="120"></canvas>
    @else
        <p class="text-gray-400">Belum ada data produk untuk ditampilkan.</p>
    @endif
</div>

{{-- 🔹 Aktivitas Terbaru --}}
<div class="bg-panel rounded-xl p-6 shadow-xl border border-gray-700/50">
    <h2 class="text-lg font-bold text-gray-100 mb-4">🕒 Aktivitas Terbaru</h2>

    <div class="max-h-64 overflow-y-auto pr-2 custom-scroll">
        <ul class="divide-y divide-gray-700">
            @forelse($recentActivities as $activity)
                <li class="py-2 flex justify-between items-center text-gray-300">
                    <span class="text-sm">
                        {{ ucfirst($activity->type) }} - {{ $activity->product->name ?? 'Produk dihapus' }}
                        ({{ $activity->quantity }}) oleh <b>{{ $activity->user->name ?? 'Unknown' }}</b>
                    </span>
                    <span class="text-gray-500 text-xs">
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                </li>
            @empty
                <li class="text-gray-500 py-2">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div>
</div>

</div>

{{-- CSS Custom --}}

<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }

    /* Panel background agar lebih smooth */
    .bg-panel {
        background: linear-gradient(145deg, rgba(36,37,59,0.95), rgba(20,22,40,0.9));
        backdrop-filter: blur(20px);
        border-radius: 16px;
    }

    /* Scrollbar modern */
    .custom-scroll::-webkit-scrollbar { width: 6px; }
    .custom-scroll::-webkit-scrollbar-thumb {
        background-color: #9ca3af;
        border-radius: 9999px;
    }

    /* Efek Glow Card */
    .dashboard-card {
        position: relative;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .dashboard-card::before {
        content: "";
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.4s, transform 0.4s;
        background: radial-gradient(circle at var(--x, 50%) var(--y, 50%), rgba(255,255,255,0.3), transparent 60%);
        mix-blend-mode: overlay;
    }
    .dashboard-card:hover::before {
        opacity: 1;
        transform: scale(1.5);
    }
    .dashboard-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 0 25px var(--glow);
    }
</style>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@if(count($chartLabels) > 0)
const ctx = document.getElementById('stockChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(59,130,246,0.5)');
gradient.addColorStop(1, 'rgba(59,130,246,0.05)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: '📦 Stok Produk',
            data: @json($chartData),
            fill: true,
            backgroundColor: gradient,
            borderColor: '#3b82f6',
            borderWidth: 2,
            tension: 0.4,
            pointBackgroundColor: '#1d4ed8',
            pointRadius: 6,
            pointHoverRadius: 8,
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                labels: { color: '#e5e7eb', font: { size: 14, weight: 'bold' } }
            },
            tooltip: {
                backgroundColor: '#111827',
                titleColor: '#f9fafb',
                bodyColor: '#f9fafb',
                padding: 10,
                cornerRadius: 8,
                callbacks: {
                    label: context => ` Stok: ${context.parsed.y}`
                }
            }
        },
        scales: {
            y: { beginAtZero: true, ticks: { color: '#9ca3af' } },
            x: { ticks: { color: '#9ca3af' } }
        }
    }
});
@endif

// 🔹 Efek cahaya mengikuti kursor
document.querySelectorAll('.dashboard-card').forEach(card => {
    card.addEventListener('mousemove', e => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        card.style.setProperty('--x', `${x}px`);
        card.style.setProperty('--y', `${y}px`);
    });
});
</script>

@endsection
