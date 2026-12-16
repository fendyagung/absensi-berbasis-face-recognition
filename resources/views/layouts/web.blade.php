<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F99C19">
    <title>{{ $title ?? 'Coffee Carakita - Web Admin Dashboard' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Patrick+Hand&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                            yellow: '#FFB800',
                            cream: '#FFF6E9',
                            dark: '#181613'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        hand: ['"Patrick Hand"', '"Caveat"', 'cursive'],
                    }
                }
            }
        }
    </script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F7F7F5;
        }
        @media print {
            .no-print { display: none !important; }
            .print-full { margin-left: 0 !important; padding: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen text-neutral-900 antialiased">

    @php
        $roleLabel = $activeRole ?? 'owner';
        $currentUser = $user ?? (object)['name' => 'Fransiskus Herdyan', 'email' => 'fransiskus_herdyan@gmail.com'];
    @endphp

    <div class="min-h-screen flex bg-[#F7F7F5]">

        <!-- Mobile Sidebar Backdrop -->
        <div id="webSidebarBackdrop" onclick="toggleWebSidebar(false)" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        <!-- Left Sidebar -->
        <aside id="webSidebar" class="no-print fixed inset-y-0 left-0 z-50 w-64 bg-[#181613] text-white flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static lg:shrink-0 transition-transform duration-200 shadow-xl">
            <div class="p-5 space-y-6">
                <!-- Brand Header -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('web.owner.dashboard') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#F99C19] to-amber-400 flex items-center justify-center text-black font-black text-lg shadow">
                            ☕
                        </div>
                        <div>
                            <span class="font-hand text-2xl font-bold text-[#F99C19] leading-none block">Carakita</span>
                            <span class="text-[10px] font-semibold text-neutral-400 uppercase tracking-wider">Web Dashboard</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleWebSidebar(false)" class="lg:hidden text-neutral-400 hover:text-white p-1">✕</button>
                </div>

                <!-- Role Switcher (Untuk Demo Owner & Finance) -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-1.5 grid grid-cols-2 gap-1 text-xs font-bold">
                    <a href="{{ route('web.owner.dashboard') }}"
                       class="py-2 text-center rounded-xl transition {{ $roleLabel === 'owner' ? 'bg-[#F99C19] text-black shadow-sm' : 'text-neutral-300 hover:text-white hover:bg-white/5' }}">
                        Owner
                    </a>
                    <a href="{{ route('web.finance.dashboard') }}"
                       class="py-2 text-center rounded-xl transition {{ $roleLabel === 'finance' ? 'bg-[#F99C19] text-black shadow-sm' : 'text-neutral-300 hover:text-white hover:bg-white/5' }}">
                        Finance
                    </a>
                </div>

                <!-- Sidebar Navigation -->
                <nav class="space-y-1.5 text-xs font-semibold">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-neutral-500 pb-1">
                        Menu {{ $roleLabel === 'finance' ? 'Finance & Payroll' : 'Manajemen Owner' }}
                    </p>

                    @if($roleLabel === 'owner')
                        <a href="{{ route('web.owner.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.dashboard') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>📊</span>
                            <span>Dashboard & Grafik</span>
                        </a>
                        <a href="{{ route('web.owner.report') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.report') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>📈</span>
                            <span>Laporan Divisi</span>
                        </a>
                        <a href="{{ route('web.owner.attendance-history') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.attendance-history') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>🕒</span>
                            <span>Riwayat Absensi</span>
                        </a>
                        <a href="{{ route('web.owner.employees') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.employees') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>👥</span>
                            <span>Data Karyawan</span>
                        </a>
                        <a href="{{ route('web.owner.leave-approvals') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.leave-approvals') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>📋</span>
                            <span>Approval Izin & Cuti</span>
                        </a>
                        <a href="{{ route('web.owner.schedule') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.schedule') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>📅</span>
                            <span>Jadwal Shift PDF</span>
                        </a>
                        <a href="{{ route('web.owner.notes') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.owner.notes') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>📝</span>
                            <span>Catatan Operasional</span>
                        </a>
                    @else
                        <a href="{{ route('web.finance.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('web.finance.dashboard') ? 'bg-[#F99C19]/15 text-[#F99C19] border border-[#F99C19]/30 font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-white' }}">
                            <span>💰</span>
                            <span>Rekap & Grafik Payroll</span>
                        </a>
                        <a href="{{ route('finance.export', ['month' => request('month', now()->month), 'year' => request('year', now()->year)]) }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-neutral-300 hover:bg-white/5 hover:text-white transition">
                            <span>📥</span>
                            <span>Ekspor CSV / Excel</span>
                        </a>
                    @endif

                    <div class="pt-4 border-t border-white/10 space-y-1.5">
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-neutral-500 pb-1">
                            Mode Tampilan & Akses
                        </p>
                        <a href="{{ route('web.login') }}"
                           class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-neutral-300 hover:bg-white/5 hover:text-white transition">
                            <span>🔐</span>
                            <span>Halaman Login Web</span>
                        </a>
                        <a href="{{ route('canvas') }}"
                           class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-amber-300 hover:bg-amber-400/10 transition">
                            <span>📱</span>
                            <span>Lihat Versi Mobile (Canvas)</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Sidebar Bottom User Card -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 bg-white/5 rounded-2xl p-3">
                    <div class="w-9 h-9 rounded-full bg-[#F99C19] text-black font-black flex items-center justify-center text-xs shrink-0">
                        {{ strtoupper(substr($currentUser->name ?? 'C', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-white truncate">{{ $currentUser->name ?? 'Carakita Admin' }}</p>
                        <p class="text-[10px] text-neutral-400 truncate uppercase">{{ $roleLabel }}</p>
                    </div>
                    @if($roleLabel === 'owner')
                        <button type="button" onclick="document.getElementById('webModalOwnerProfile').classList.remove('hidden')" title="Edit Profil Owner" class="text-neutral-300 hover:text-[#F99C19] p-1 transition text-xs">
                            ✏️
                        </button>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar" class="text-neutral-400 hover:text-red-400 p-1 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Column -->
        <div class="flex-1 flex flex-col min-w-0 print-full">

            <!-- Topbar -->
            <header class="no-print sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-neutral-200/80 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleWebSidebar(true)" class="lg:hidden p-2 rounded-xl bg-neutral-100 hover:bg-neutral-200 text-neutral-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-extrabold text-neutral-900 leading-tight">
                            {{ $pageHeading ?? 'Dashboard' }}
                        </h1>
                        <p class="text-xs text-neutral-500">
                            {{ $pageSubheading ?? 'Sistem Presensi Karyawan Face Recognition & GPS — Kopi CaraKita Yogyakarta' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if(!empty($isDemoData))
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold">
                            <span class="w-2 h-2 rounded-full bg-[#F99C19]"></span>
                            Data Simulasi Demo
                        </span>
                    @elseif(isset($isDemoData))
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Live Database
                        </span>
                    @endif

                    <div class="hidden md:flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-neutral-100 text-xs font-bold text-neutral-700">
                        <span>🕒</span>
                        <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMM Y') }}</span>
                        <span class="text-neutral-400">|</span>
                        <span id="webLiveClock" class="text-[#E28608] font-extrabold">{{ \Carbon\Carbon::now()->format('H:i:s') }}</span>
                        <span>WIB</span>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success') || session('error'))
                <div class="px-4 sm:px-8 pt-4 no-print">
                    @if(session('success'))
                        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
                            <span>✓ {{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold flex items-center justify-between">
                            <span>⚠ {{ session('error') }}</span>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-8 max-w-[1440px] w-full mx-auto">
                @yield('content')
            </main>

        </div>
    </div>

    @if(($activeRole ?? 'owner') === 'owner')
        <!-- Modal Edit Profil Owner -->
        <div id="webModalOwnerProfile" class="no-print fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-extrabold text-neutral-900">Edit Profil Owner</h3>
                    <button type="button" onclick="document.getElementById('webModalOwnerProfile').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700">✕</button>
                </div>
                <form action="{{ route('web.owner.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Nama Owner</label>
                        <input type="text" name="name" value="{{ $currentUser->name ?? 'Fransiskus Herdyan' }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ $currentUser->email ?? 'fransiskus_herdyan@gmail.com' }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">No. Telepon</label>
                        <input type="text" name="phone_number" value="{{ $currentUser->phone_number ?? '081234567890' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Password Baru (Opsional)</label>
                        <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin ubah" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="document.getElementById('webModalOwnerProfile').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500 hover:bg-neutral-100">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs">Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function toggleWebSidebar(open) {
            const sidebar = document.getElementById('webSidebar');
            const backdrop = document.getElementById('webSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        setInterval(() => {
            const el = document.getElementById('webLiveClock');
            if (el) {
                el.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false });
            }
        }, 1000);
    </script>
    @stack('scripts')
</body>
</html>
