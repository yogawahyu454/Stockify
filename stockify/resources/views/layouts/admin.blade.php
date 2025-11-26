<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok @yield('title') - Stockify</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        /* --- Background dengan efek partikel lembut --- */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle at top left, #1a1c2e, #111827, #0f172a);
            z-index: -2;
        }

        #particles-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
        }

        /* --- Animasi Slide dan Fade --- */
        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-slide-in { animation: slideIn 0.6s ease-out; }
        .animate-fade-up { animation: fadeUp 0.6s ease-out; }

        /* Hover Glow */
        .hover-glow:hover {
            box-shadow: 0 0 15px rgba(147, 51, 234, 0.5);
            transform: translateX(6px);
        }
    </style>
</head>
<body class="min-h-screen flex text-gray-100 relative">

    <!-- Efek Partikel -->
    <canvas id="particles-bg"></canvas>

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900/95 text-gray-100 backdrop-blur-xl min-h-screen flex flex-col shadow-2xl animate-slide-in">
        <div class="px-6 py-6 text-3xl font-extrabold tracking-wide text-center bg-gradient-to-r from-purple-600 to-indigo-600 shadow-lg rounded-b-2xl">
            STOCKIFY
        </div>

        <nav class="mt-8 flex-1 px-4 space-y-1">
            @php
                $menus = [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => '📊'],
                    ['label' => 'Produk', 'route' => 'admin.products.index', 'icon' => '📦'],
                    ['label' => 'Stok', 'route' => 'admin.stock.index', 'icon' => '📈'],
                    ['label' => 'Supplier', 'route' => 'admin.suppliers.index', 'icon' => '🏭'],
                    ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => '👤'],
                    ['label' => 'Laporan', 'route' => 'admin.reports.index', 'icon' => '📑'],
                    //['label' => 'Pengaturan', 'route' => 'admin.settings.index', 'icon' => '⚙️'],
                ];
            @endphp

            @foreach ($menus as $menu)
                <a href="{{ route($menu['route']) }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-300 hover-glow
                        {{ request()->routeIs($menu['route']) 
                            ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg scale-[1.03]' 
                            : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <span>{{ $menu['icon'] }}</span>
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="px-4 py-6 border-t border-gray-800">
            @csrf
            <button type="submit"
                class="flex items-center gap-3 w-full px-4 py-2 text-red-400 font-medium rounded-lg transition-all duration-200 hover:bg-gray-800 hover:text-red-500 hover:translate-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5" />
                </svg>
                Logout
            </button>
        </form>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 h-screen overflow-y-auto p-6 animate-fade-up">
        <header class="bg-white/10 backdrop-blur-md shadow-xl rounded-xl px-6 py-4 mb-6 flex justify-between items-center border border-gray-700 transition-all duration-300 hover:shadow-2xl">
            <div>
                <h1 class="text-2xl font-bold text-white">@yield('title')</h1>
                <p class="text-sm text-gray-400">Selamat datang di panel Admin Stockify 👋</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="font-semibold text-gray-100">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->role }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 flex items-center justify-center text-white font-bold shadow-md">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-xl p-6 border border-gray-700 hover:shadow-2xl transition-all duration-500">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
    @yield('scripts')

    <!-- Script Partikel -->
    <script>
        const canvas = document.getElementById('particles-bg');
        const ctx = canvas.getContext('2d');
        let particles = [];
        const numParticles = 80;

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        for (let i = 0; i < numParticles; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                radius: Math.random() * 2,
                dx: (Math.random() - 0.5) * 0.5,
                dy: (Math.random() - 0.5) * 0.5,
            });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.8)';

            particles.forEach(p => {
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fill();

                p.x += p.dx;
                p.y += p.dy;

                if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
            });

            requestAnimationFrame(animate);
        }

        animate();
    </script>
</body>
</html>
