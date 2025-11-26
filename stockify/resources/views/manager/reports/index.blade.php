@extends('layouts.manager')

@section('title', 'Laporan Manajer Gudang')

@section('content')
<div class="p-6 space-y-10">

    {{-- Header --}}
    <h1 class="text-2xl font-bold text-white flex items-center gap-2">
        📊 Laporan Manajer Gudang
    </h1>

    {{-- Kartu Menu --}}
    <div class="grid md:grid-cols-2 gap-10">

        {{-- Laporan Stok Barang --}}
        <a href="{{ route('manager.reports.stock') }}" 
           class="report-card from-purple-500 to-indigo-500"
           style="--glow: rgba(168,85,247,0.6)">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold flex items-center gap-2">
                        📦 Laporan Stok Barang
                    </h2>
                    <p class="text-indigo-100 mt-2">Lihat stok per kategori dan periode</p>
                </div>
                <div class="text-5xl">📈</div>
            </div>
        </a>

        {{-- Barang Masuk & Keluar --}}
        <a href="{{ route('manager.reports.transactions') }}" 
           class="report-card from-emerald-400 to-cyan-500"
           style="--glow: rgba(16,185,129,0.6)">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold flex items-center gap-2">
                        🔁 Barang Masuk & Keluar
                    </h2>
                    <p class="text-emerald-100 mt-2">Lihat riwayat transaksi stok</p>
                </div>
                <div class="text-5xl">📊</div>
            </div>
        </a>
    </div>

</div>

{{-- Style --}}
<style>
    body {
        background: radial-gradient(circle at top left, #1b1c2e, #111827, #0f172a);
        color: #f3f4f6;
    }

    /* --- Warna Card Bergradasi Modern --- */
    .report-card {
        display: block;
        padding: 2rem;
        border-radius: 1.5rem; /* lembut */
        color: white;
        text-decoration: none;
        background-image: linear-gradient(to bottom right, var(--from, #4f46e5), var(--to, #7c3aed));
        background-size: 200% 200%;
        transition: all 0.4s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        position: relative;
        overflow: hidden;
    }

    /* Glow efek lembut di sekitar card */
    .report-card::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        background: radial-gradient(circle at var(--x, 50%) var(--y, 50%), rgba(255,255,255,0.25), transparent 60%);
        opacity: 0;
        transition: opacity 0.4s, transform 0.4s;
    }

    /* Hover */
    .report-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 0 30px var(--glow), 0 8px 25px rgba(0,0,0,0.5);
        background-position: right bottom;
    }

    .report-card:hover::after {
        opacity: 1;
        transform: scale(1.3);
    }

    /* Animasi gradient pelan agar dinamis */
    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .report-card {
        animation: gradientMove 8s ease infinite;
    }
</style>

{{-- Efek kursor mengikuti cahaya --}}
<script>
document.querySelectorAll('.report-card').forEach(card => {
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
