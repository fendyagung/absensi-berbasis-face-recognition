<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFCD05">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.json">
    <title>{{ $title ?? 'Coffee Carakita - Sistem Presensi Online' }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans, Caveat & Patrick Hand -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Caveat:wght@600;700&family=Patrick+Hand&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            orange: '#F99C19',
                            'orange-dark': '#E28608',
                            yellow: '#FFCD05',
                            'yellow-light': '#FED136',
                            gold: '#FFB800',
                            dark: '#1A1815'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        brand: ['"Caveat"', 'cursive', 'sans-serif'],
                        hand: ['"Patrick Hand"', '"Caveat"', 'cursive']
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #121214;
        }
        .brand-orange {
            background-color: #F99C19 !important;
        }
        .brand-gradient {
            background-color: #F99C19 !important;
        }
        .welcome-gradient {
            background: linear-gradient(180deg, #F99C19 0%, #F99C19 35%, #FDE2BD 65%, #FFFFFF 90%) !important;
        }
        .brand-gradient-soft {
            background: linear-gradient(180deg, #FFC700 0%, #FF9800 100%);
        }
        .brand-button-gradient {
            background-color: #F99C19;
        }
        /* Hide scrollbars for clean app look */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        @keyframes scanBeam {
            0% { top: 15%; opacity: 0.3; }
            50% { top: 80%; opacity: 1; }
            100% { top: 15%; opacity: 0.3; }
        }
        .animate-scan-beam {
            animation: scanBeam 2.5s infinite ease-in-out;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen text-gray-900 antialiased bg-neutral-900">

    <!-- Top Navigation Bar for Quick Navigation / Preview -->
    <header class="sticky top-0 z-50 bg-neutral-950/95 backdrop-blur border-b border-neutral-800 text-white px-4 py-2.5">
        <div class="max-w-[1700px] mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-amber-500 to-yellow-400 flex items-center justify-center font-black text-black text-sm shadow">
                    ☕
                </div>
                <div>
                    <h1 class="font-extrabold text-sm tracking-wide text-amber-400 flex items-center gap-2">
                        <span>COFFEE CARAKITA</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-400/10 text-amber-300 font-semibold border border-amber-400/20">Client Ready</span>
                    </h1>
                    <p class="text-[11px] text-neutral-400">Sistem Presensi Online Berbasis Face Recognition & GPS</p>
                </div>
            </div>

            <!-- Screen Selector Tabs -->
            <nav class="flex items-center flex-wrap gap-2 text-xs font-semibold">
                <a href="{{ route('web.owner.dashboard') }}" 
                   class="px-3.5 py-1.5 rounded-full transition flex items-center gap-1.5 bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-500/25 font-bold">
                    <span>💻</span>
                    <span>Versi Web + Grafik</span>
                </a>

                <a href="{{ route('canvas') }}" 
                   class="px-3.5 py-1.5 rounded-full transition flex items-center gap-1.5 {{ request()->routeIs('canvas') ? 'bg-amber-400 text-black shadow-sm font-bold ring-2 ring-amber-300' : 'bg-neutral-800 text-neutral-300 hover:bg-neutral-700' }}">
                    <span>🖼️</span>
                    <span>Master Canvas (17 Mockup Rapi)</span>
                </a>

                <div class="h-4 w-px bg-neutral-700 mx-1 hidden sm:block"></div>

                <!-- Dropdown Quick Nav -->
                <a href="{{ route('splash') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-300 transition text-[11px]">Splash</a>
                <a href="{{ route('select-role') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-300 transition text-[11px]">Role</a>
                <a href="{{ route('login') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-300 transition text-[11px]">Login</a>
                <a href="{{ route('register') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-300 transition text-[11px]">Register</a>
                <a href="{{ route('attendance.terminal') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-amber-400 transition text-[11px]">Terminal</a>
                <a href="{{ route('owner.employees') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-amber-400 transition text-[11px]">Karyawan</a>
                <a href="{{ route('owner.leave-history') }}" class="px-2.5 py-1 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-amber-400 transition text-[11px]">Riwayat</a>
            </nav>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="py-4 sm:py-6 px-2 flex justify-center items-center min-h-[calc(100vh-65px)]">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>