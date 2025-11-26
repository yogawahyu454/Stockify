@extends('layouts.manager')

@section('title', 'Dashboard Manager')

@section('content')
<div class="p-8 space-y-8">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-white flex items-center gap-3">
            📊 Dashboard Manager
        </h1>
        <span class="text-sm text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>

    {{-- 🔹 Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $cards = [
                [
                    'title' => '⚠️ Stok Menipis',
                    'value' => $lowStockCount,
                    'gradient' => 'from-yellow-400 via-amber-500 to-orange-500',
                    'glow' => 'rgba(250,204,21,0.6)',
                    'desc' => 'Produk di bawah stok minimum'
                ],
                [
                    'title' => '📥 Barang Masuk Hari Ini',
                    'value' => $todayIn,
                    'gradient' => 'from-green-400 via-emerald-500 to-teal-600',
                    'glow' => 'rgba(16,185,129,0.6)',
                    'desc' => 'Total barang diterima'
                ],
                [
                    'title' => '📤 Barang Keluar Hari Ini',
                    'value' => $todayOut,
                    'gradient' => 'from-pink-500 via-rose-500 to-red-500',
                    'glow' => 'rgba(244,63,94,0.6)',
                    'desc' => 'Total barang dikirim'
                ],
            ];
        @endphp

        @foreach ($cards as $c)
        <div class="relative rounded-2xl p-4 shadow-md overflow-hidden border border-white/10 
                    transition-all duration-500 hover:scale-[1.03]"
             style="--glow: {{ $c['glow'] }}">
            <div class="absolute inset-0 bg-gradient-to-br {{ $c['gradient'] }} opacity-90"></div>
            <div class="relative text-white space-y-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold">{{ $c['title'] }}</h2>
                </div>
                <p class="text-4xl font-extrabold drop-shadow-lg leading-tight">{{ $c['value'] }}</p>
                <p class="text-xs opacity-90">{{ $c['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- 🔹 Aktivitas Hari Ini --}}
    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-5 shadow-lg border border-white/10 
                transition-all duration-500 hover:shadow-[0_0_25px_rgba(99,102,241,0.3)]">
        <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
            🕒 Aktivitas Hari Ini
        </h2>

        <div class="max-h-64 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-gray-800">
            <ul class="divide-y divide-gray-700/50">
                @forelse($recentActivities as $activity)
                    <li class="py-3 flex justify-between items-center hover:bg-white/5 px-3 rounded-xl transition text-gray-100">
                        <span class="text-sm">
                            {{ ucfirst($activity->type) }} - 
                            {{ $activity->product->name ?? 'Produk dihapus' }}
                            ({{ $activity->quantity }})
                        </span>
                        <span class="text-gray-500 text-xs">
                            {{ $activity->created_at->diffForHumans() }}
                        </span>
                    </li>
                @empty
                    <li class="py-3 text-gray-500 text-center">Tidak ada aktivitas hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- ✨ Efek Glow --}}
<script>
document.querySelectorAll('.dashboard-card, .rounded-2xl').forEach(card => {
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
