@extends('layouts.mobile', ['title' => 'Carakita Master Showcase - 17 UI Mockup Flows'])

@section('content')
<div class="w-full max-w-[1720px] mx-auto px-2 sm:px-4 py-2 select-none" id="canvasRoot">

    <!-- ================= MASTER HEADER & CONTROL BAR ================= -->
    <div class="bg-neutral-950/80 border border-neutral-800 rounded-3xl p-5 mb-8 backdrop-blur-md shadow-2xl">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 border-b border-neutral-800/80 pb-5">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Client-Ready Presentation
                    </span>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-amber-400/10 text-amber-300 font-bold border border-amber-400/20">
                        17 Mockup Layar Lengkap
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight flex items-center gap-3">
                    <span>Arsitektur UI Presensi Coffee Carakita</span>
                </h1>
                <p class="text-neutral-400 text-xs sm:text-sm mt-1 max-w-3xl leading-relaxed">
                    Struktur alur aplikasi yang telah dirapikan secara sistematis berdasarkan peran (Owner, Finance, Staff/Barista), integrasi biometrik Face Recognition AI, Geofencing GPS Condongcatur, dan sistem persetujuan lampiran absensi.
                </p>
            </div>

            <!-- View Switcher & Zoom Controls -->
            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Search Box -->
                <div class="relative">
                    <input type="text" 
                           id="filterKeyword" 
                           placeholder="Cari layar (contoh: wajah, owner)..." 
                           class="w-48 sm:w-56 px-3 py-1.5 pl-8 bg-neutral-900 border border-neutral-700 rounded-xl text-xs text-white placeholder:text-neutral-500 focus:outline-none focus:border-amber-400 transition">
                    <span class="absolute left-2.5 top-2 text-neutral-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                </div>

                <!-- Mode Display Toggle -->
                <div class="flex items-center bg-neutral-900 p-1 rounded-xl border border-neutral-700/80 text-xs">
                    <button type="button" 
                            id="btnModeFlow" 
                            onclick="switchLayoutMode('flow')" 
                            class="px-3 py-1 rounded-lg font-bold transition bg-amber-400 text-black shadow-sm">
                        Alur Pengguna (Flow)
                    </button>
                    <button type="button" 
                            id="btnModeGrid" 
                            onclick="switchLayoutMode('grid')" 
                            class="px-3 py-1 rounded-lg font-bold transition text-neutral-400 hover:text-white">
                        Grid Canvas
                    </button>
                </div>

                <!-- Zoom Controls -->
                <div class="flex items-center bg-neutral-900 p-1 rounded-xl border border-neutral-700/80 text-xs">
                    <button type="button" onclick="adjustZoom(-0.1)" class="w-7 h-7 flex items-center justify-center text-neutral-300 hover:text-white hover:bg-neutral-800 rounded-lg transition" title="Zoom Out">-</button>
                    <span id="zoomLabel" class="px-2 font-mono font-bold text-amber-400 text-[11px]">100%</span>
                    <button type="button" onclick="adjustZoom(0.1)" class="w-7 h-7 flex items-center justify-center text-neutral-300 hover:text-white hover:bg-neutral-800 rounded-lg transition" title="Zoom In">+</button>
                    <button type="button" onclick="resetZoom()" class="px-2 h-7 flex items-center justify-center text-neutral-400 hover:text-white text-[10px] font-semibold border-l border-neutral-800">Reset</button>
                </div>
            </div>
        </div>

        <!-- Filter Pills Bar -->
        <div class="flex items-center flex-wrap gap-2 pt-4">
            <span class="text-xs font-bold text-neutral-400 mr-1">Filter Alur:</span>
            <button type="button" onclick="filterFlow('all', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-black shadow-sm transition">
                Semua (17 Layar)
            </button>
            <button type="button" onclick="filterFlow('flow-1', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                🚀 Flow 1: Onboarding & Auth (4)
            </button>
            <button type="button" onclick="filterFlow('flow-2', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                ☕ Flow 2: Presensi Barista & Face AI (5)
            </button>
            <button type="button" onclick="filterFlow('flow-3', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                📍 Flow 3: Terminal Map & Jam (2)
            </button>
            <button type="button" onclick="filterFlow('flow-4', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                👑 Flow 4: Owner & Karyawan (2)
            </button>
            <button type="button" onclick="filterFlow('flow-5', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                📋 Flow 5: Riwayat & Persetujuan (4)
            </button>
        </div>
    </div>


    <!-- ================= CANVAS WRAPPER (ZOOMABLE CONTAINER) ================= -->
    <div id="zoomableCanvas" class="transition-transform duration-200 origin-top space-y-14">

        <!-- ========================================================================= -->
        <!-- ================= FLOW 1: ONBOARDING, AUTENTIKASI & REGISTRASI ============ -->
        <!-- ========================================================================= -->
        <section id="flow-1" class="flow-section space-y-5">
            <!-- Flow Banner -->
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 border border-amber-500/30 font-black text-sm flex items-center justify-center">1</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 1: Onboarding, Autentikasi & Registrasi</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-neutral-800 text-amber-400">Publik / Tamu</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Pengenalan brand Carakita, pemilihan peran login (Owner, Finance, Staff), hingga registrasi karyawan baru.</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">4 Mockup Screens</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 justify-items-center">

                <!-- [SCREEN 1.1: SPLASH SCREEN] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="splash home brand logo">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">1.1 Splash Screen</span>
                        <a href="{{ route('splash') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between items-center px-6 py-8 relative overflow-hidden">
                            <div class="h-10"></div>
                            <div class="flex flex-col items-center justify-center text-center my-auto z-10">
                                <x-logo-carakita size="large" textColor="text-white" :showSubtitle="true" />
                            </div>
                            <div class="w-full flex flex-col items-center space-y-3 z-10 pb-4">
                                <a href="{{ route('select-role') }}" 
                                   class="w-full py-3.5 px-6 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-xs tracking-widest rounded-full shadow-lg text-center transition">
                                    MULAI PRESENSI
                                </a>
                                <p class="text-[10px] font-bold text-neutral-900/70 tracking-widest uppercase">
                                    Sistem Presensi Karyawan
                                </p>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 1.2: ROLE SELECTION] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="role login as welcome owner finance staff">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">1.2 Pemilihan Peran (Role)</span>
                        <a href="{{ route('select-role') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between items-center px-6 pt-5 pb-6 relative overflow-hidden">
                            <div class="w-full flex flex-col items-center text-center z-10">
                                <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-85" />
                                <div class="mt-2 text-center text-neutral-950 leading-tight">
                                    <h2 class="text-[12px] font-black tracking-wider uppercase">WELCOME TO THE</h2>
                                    <h3 class="text-[12px] font-black tracking-wider uppercase">ONLINE ATTENDANCE SYSTEM</h3>
                                    <h4 class="text-[12px] font-black tracking-wider uppercase">COFFEE CARAKITA</h4>
                                </div>
                            </div>

                            <div class="w-full flex flex-col items-center my-auto z-10 py-1">
                                <span class="text-xs font-bold text-neutral-950 mb-1">Login as?</span>
                                <x-illustration-barista class="my-0.5 scale-90" />
                            </div>

                            <div class="w-full flex flex-col space-y-2.5 z-10 pt-1">
                                <a href="{{ route('login', ['role' => 'owner']) }}" class="w-full py-3.5 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-xs tracking-widest rounded-full shadow-md text-center transition">OWNER</a>
                                <a href="{{ route('login', ['role' => 'finance']) }}" class="w-full py-3.5 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-xs tracking-widest rounded-full shadow-md text-center transition">FINANCE</a>
                                <a href="{{ route('login', ['role' => 'staff']) }}" class="w-full py-3.5 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-xs tracking-widest rounded-full shadow-md text-center transition">STAFF</a>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 1.3: LOGIN] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="login masuk email password stay logged in">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">1.3 Login Pengguna</span>
                        <a href="{{ route('login') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full bg-[#FFCD05] flex flex-col justify-between">
                            <div class="px-7 pt-4 pb-4">
                                <h1 class="text-2xl font-black text-neutral-950 tracking-wide uppercase mt-1">
                                    LOGIN
                                </h1>
                            </div>

                            <div class="flex-1 bg-white rounded-t-[36px] shadow-2xl px-7 pt-6 pb-4 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <div class="space-y-1">
                                        <span class="block text-xs font-black text-neutral-900">Email</span>
                                        <input type="email" placeholder="Enter your email" class="w-full px-1 py-1 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly value="staff@carakita.com">
                                    </div>
                                    <div class="space-y-1">
                                        <span class="block text-xs font-black text-neutral-900">Password</span>
                                        <div class="relative flex items-center">
                                            <input type="password" value="••••••••" class="w-full px-1 py-1 pr-7 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly>
                                            <span class="absolute right-1 text-neutral-400 text-xs">👁️</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between text-[11px] pt-1 text-neutral-500">
                                        <span class="flex items-center gap-1">
                                            <input type="checkbox" checked class="w-3 h-3 text-amber-500 rounded" readonly>
                                            <span>Stay logged in?</span>
                                        </span>
                                        <span class="text-amber-600 font-bold">Forgot Password?</span>
                                    </div>

                                    <a href="{{ route('login') }}" class="block w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-extrabold text-xs tracking-wider rounded-full shadow text-center uppercase">
                                        Login
                                    </a>

                                    <div class="text-center text-[11px] text-neutral-600">
                                        Don't have an account yet? <span class="font-bold text-amber-600">Register here</span>
                                    </div>
                                </div>

                                <!-- Social Logins -->
                                <div class="mt-4 pt-3 border-t border-neutral-100 flex flex-col items-center">
                                    <span class="text-[11px] font-medium text-neutral-400 relative px-4 bg-white -mt-5">
                                        Or login with
                                    </span>
                                    <div class="flex items-center justify-center space-x-4 mt-3">
                                        <div class="w-9 h-9 rounded-full bg-neutral-50 border border-neutral-200 flex items-center justify-center shadow-xs">
                                            <span class="text-xs font-black text-red-500">M</span>
                                        </div>
                                        <div class="w-9 h-9 rounded-full bg-neutral-50 border border-neutral-200 flex items-center justify-center shadow-xs">
                                            <span class="text-xs font-black text-blue-600">f</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 1.4: REGISTER] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="register daftar karyawan avatar foto name email phone password">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">1.4 Registrasi Karyawan</span>
                        <a href="{{ route('register') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full bg-[#FFCD05] flex flex-col justify-between">
                            <div class="px-7 pt-4 pb-10">
                                <h1 class="text-2xl font-black text-neutral-950 tracking-wide uppercase mt-1">
                                    REGISTER
                                </h1>
                            </div>

                            <div class="flex-1 bg-white rounded-t-[36px] shadow-2xl px-7 pt-11 pb-4 flex flex-col justify-between relative mt-2">
                                <!-- Camera Avatar Floating Button -->
                                <div class="absolute -top-11 left-1/2 transform -translate-x-1/2 z-20">
                                    <div class="w-20 h-20 rounded-full bg-neutral-100 border-4 border-white shadow-lg flex items-center justify-center text-neutral-600">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="space-y-0.5">
                                        <span class="block text-xs font-black text-neutral-900">Name</span>
                                        <input type="text" placeholder="Your Name, e.g : John Doe" class="w-full px-1 py-1 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly>
                                    </div>
                                    <div class="space-y-0.5">
                                        <span class="block text-xs font-black text-neutral-900">Email</span>
                                        <input type="email" placeholder="Your email, e.g : johndoe@gmail.com" class="w-full px-1 py-1 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly>
                                    </div>
                                    <div class="space-y-0.5">
                                        <span class="block text-xs font-black text-neutral-900">Phone Number</span>
                                        <input type="text" placeholder="Your phone number, e.g : +01 112 xxx xxx" class="w-full px-1 py-1 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly>
                                    </div>
                                    <div class="space-y-0.5">
                                        <!-- FIXED FROM FIGMA BUG: Changed first label to Password -->
                                        <span class="block text-xs font-black text-neutral-900 flex items-center justify-between">
                                            <span>Password</span>
                                            <span class="text-[9px] text-emerald-600 font-bold bg-emerald-50 px-1 rounded">Fixed Label</span>
                                        </span>
                                        <div class="relative flex items-center">
                                            <input type="password" placeholder="Your password, at least 8 character." class="w-full px-1 py-1 pr-7 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly>
                                            <span class="absolute right-1 text-neutral-400 text-xs">👁️</span>
                                        </div>
                                    </div>
                                    <div class="space-y-0.5">
                                        <span class="block text-xs font-black text-neutral-900">Confirm Password</span>
                                        <div class="relative flex items-center">
                                            <input type="password" placeholder="Re-type your password" class="w-full px-1 py-1 pr-7 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:outline-none" readonly>
                                            <span class="absolute right-1 text-neutral-400 text-xs">👁️</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('register') }}" class="block w-full py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-extrabold text-xs tracking-wider rounded-full shadow text-center uppercase">
                                        Register
                                    </a>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>
        </section>


        <!-- ========================================================================= -->
        <!-- ================= FLOW 2: STAFF ATTENDANCE & BIOMETRIC FACE AI =========== -->
        <!-- ========================================================================= -->
        <section id="flow-2" class="flow-section space-y-5">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-orange-500/20 text-orange-400 border border-orange-500/30 font-black text-sm flex items-center justify-center">2</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 2: Presensi Barista / Staff & Face Biometric AI</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-orange-500/10 text-orange-400">Staff / Barista</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Layar beranda staf barista, pendaftaran wajah biometrik, kamera pemindai geofence Condongcatur, pemindai HUD, hingga layar sukses.</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">5 Mockup Screens</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 justify-items-center">

                <!-- [SCREEN 2.1: STAFF DASHBOARD] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="dashboard staff barista diva cahya registrasi wajah status">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">2.1 Beranda Barista</span>
                        <a href="{{ route('staff.dashboard') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <!-- Search & Title -->
                            <div class="w-full">
                                <div class="relative flex items-center mb-1">
                                    <span class="absolute left-3 text-neutral-400">🔍</span>
                                    <input type="text" placeholder="Hinted search text" class="w-full pl-9 pr-4 py-2 bg-white text-xs rounded-full shadow-xs" readonly>
                                </div>
                                <p class="text-[11px] font-bold text-center text-neutral-900 mt-2">Aplikasi Absensi Coffee Cara Kita</p>
                            </div>

                            <!-- Profile Card -->
                            <div class="bg-white rounded-3xl p-4 shadow-md flex items-center space-x-3.5 my-2">
                                <div class="w-14 h-14 rounded-2xl bg-neutral-100 overflow-hidden shrink-0 border border-neutral-200">
                                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120&auto=format&fit=crop&q=80" alt="Diva" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-neutral-400 block">Selamat Datang,</span>
                                    <h3 class="text-sm font-black text-neutral-900 leading-tight">Diva Cahya</h3>
                                    <span class="text-[10px] text-neutral-500 font-semibold block mt-0.5">Application Engineer</span>
                                </div>
                            </div>

                            <!-- Status Card -->
                            <div class="bg-white rounded-3xl p-4 shadow-md space-y-2">
                                <div class="flex items-center justify-between border-b border-neutral-100 pb-2">
                                    <div>
                                        <h4 class="text-xs font-black text-neutral-900">Status Hari Ini</h4>
                                        <span class="text-[9px] text-neutral-400">Kamis, 8 Oktober 2026</span>
                                    </div>
                                    <span class="text-[9px] font-black text-red-500 text-right">Anda Belum<br>Registrasi Wajah<br><span class="text-[8px] text-neutral-400">--:--</span></span>
                                </div>
                                <div class="flex items-center justify-between text-xs pt-1">
                                    <span class="text-neutral-700 font-bold flex items-center gap-1">➔ Absen Masuk</span>
                                    <span class="text-neutral-700 font-bold flex items-center gap-1">➔ Absen Keluar</span>
                                </div>
                            </div>

                            <!-- Big Face Register Button -->
                            <div class="w-full flex justify-center my-3">
                                <a href="{{ route('attendance.register-face') }}" class="w-28 h-28 bg-white hover:bg-neutral-50 rounded-3xl shadow-lg border border-white/80 flex flex-col items-center justify-center p-2 text-center transition transform active:scale-95">
                                    <span class="text-3xl mb-1">😊</span>
                                    <span class="text-[11px] font-black text-neutral-900">Registrasi Wajah</span>
                                </a>
                            </div>

                            <div class="h-2"></div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 2.2: FACE ENROLLMENT GUIDE] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="panduan wajah registrasi ambil gambar lingkaran">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">2.2 Registrasi Wajah</span>
                        <a href="{{ route('attendance.register-face') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between items-center px-6 pt-7 pb-8 text-center">
                            <h2 class="text-sm font-black text-neutral-950 tracking-wide mt-2">
                                Pastikan wajah anda<br>dalam lingkaran
                            </h2>

                            <!-- Viewfinder Brackets -->
                            <div class="relative w-52 h-64 my-auto flex items-center justify-center">
                                <div class="absolute inset-2 rounded-3xl bg-black/5 flex items-center justify-center">
                                    <svg class="w-24 h-24 text-neutral-900/30" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zm-7 18a7 7 0 0114 0H5z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="absolute top-0 left-0 w-10 h-10 border-t-6 border-l-6 border-neutral-950 rounded-tl-2xl"></div>
                                <div class="absolute top-0 right-0 w-10 h-10 border-t-6 border-r-6 border-neutral-950 rounded-tr-2xl"></div>
                                <div class="absolute bottom-0 left-0 w-10 h-10 border-b-6 border-l-6 border-neutral-950 rounded-bl-2xl"></div>
                                <div class="absolute bottom-0 right-0 w-10 h-10 border-b-6 border-r-6 border-neutral-950 rounded-br-2xl"></div>
                            </div>

                            <a href="{{ route('attendance.register-face') }}" class="w-full py-3 bg-[#0084FF] text-white font-extrabold text-xs tracking-wider rounded-full shadow-lg text-center uppercase">
                                Ambil Gambar
                            </a>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 2.3: PRESENSI SCAN WAJAH] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="presensi wajah lingkaran absen sekarang seturan condongcatur">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">2.3 Presensi Biometrik</span>
                        <a href="{{ route('attendance.scan') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-6 pt-5 pb-8 text-center">
                            <div>
                                <h1 class="text-sm font-black text-neutral-950 tracking-wider uppercase">PRESENSI</h1>
                                <p class="text-[10px] font-bold text-neutral-800">Senin 5 Oktober 2026 08:26</p>
                            </div>

                            <div class="bg-white rounded-3xl p-6 shadow-xl my-auto flex flex-col items-center">
                                <div class="w-48 h-48 rounded-full border-2 border-dashed border-amber-500 flex items-center justify-center bg-amber-50/50">
                                    <svg class="w-20 h-20 text-neutral-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zm-7 18a7 7 0 0114 0H5z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center justify-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-amber-400 text-black font-black text-[9px] shadow-2xs">☀️ Shift 1 (08:00)</span>
                                    <span class="px-2 py-0.5 rounded-md bg-black/15 text-neutral-950 font-bold text-[9px]">🌙 Shift 2 (15:00)</span>
                                </div>

                                <div class="inline-flex items-center gap-1.5 px-3 py-0.5 bg-[#0084FF] text-white rounded-full text-[9px] font-bold shadow-sm">
                                    <span>📍</span>
                                    <span>Kopi cara kita, seturan</span>
                                </div>

                                <a href="{{ route('attendance.scan') }}" class="block w-full py-2.5 bg-[#0084FF] text-white font-extrabold text-xs tracking-wider rounded-full shadow-lg text-center uppercase">
                                    Absen Sekarang
                                </a>

                                <p class="text-[9px] font-semibold text-neutral-900/80">Posisikan Wajah Dalam Bingkai</p>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 2.4: HUD SCANNER] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="hud dark scanner camera live recognition">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">2.4 HUD Scanner</span>
                        <span class="text-[10px] text-neutral-400 font-bold bg-neutral-800 px-2 py-0.5 rounded">Biometric AI</span>
                    </div>
                    <x-mobile-frame statusBarColor="text-white" batteryColor="border-white" homeBarColor="bg-neutral-400">
                        <div class="w-full h-full bg-[#3D3500] flex flex-col justify-between items-center px-6 py-12 relative overflow-hidden">
                            <div class="text-center z-10">
                                <span class="text-xs font-bold text-amber-300/80 tracking-widest uppercase">AI Face Detection</span>
                            </div>

                            <div class="relative w-56 h-72 my-auto flex items-center justify-center">
                                <div class="absolute top-0 left-0 w-12 h-12 border-t-8 border-l-8 border-black rounded-tl-3xl"></div>
                                <div class="absolute top-0 right-0 w-12 h-12 border-t-8 border-r-8 border-black rounded-tr-3xl"></div>
                                <div class="absolute bottom-0 left-0 w-12 h-12 border-b-8 border-l-8 border-black rounded-bl-3xl"></div>
                                <div class="absolute bottom-0 right-0 w-12 h-12 border-b-8 border-r-8 border-black rounded-br-3xl"></div>

                                <div class="absolute inset-x-2 h-1 bg-gradient-to-r from-transparent via-amber-400 to-transparent animate-scan-beam"></div>
                            </div>

                            <div class="w-full text-center z-10">
                                <span class="text-[11px] font-bold text-amber-200 bg-black/40 px-3 py-1 rounded-full">
                                    Memverifikasi Landmark Biometrik...
                                </span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 2.5: ABSEN SUKSES MODAL] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="absen sukses modal selesai barista checkmark">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">2.5 Layar Absen Sukses</span>
                        <a href="{{ route('attendance.success') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between items-center px-6 pt-6 pb-6">
                            <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-85" />

                            <div class="w-full bg-white rounded-3xl p-5 shadow-2xl flex flex-col items-center text-center my-auto">
                                <div class="w-20 h-28 rounded-xl border-2 border-neutral-700 bg-neutral-50 flex items-center justify-center my-2 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center text-lg font-black">
                                        ✓
                                    </div>
                                </div>

                                <h3 class="text-sm font-black text-neutral-900 mt-2">Absen Sukses</h3>
                                <p class="text-[11px] text-neutral-500">Anda keluar pukul</p>
                                <div class="text-3xl font-black text-neutral-950 my-1">17:00</div>
                                <p class="text-[10px] text-neutral-400 mb-4">Berhasil absen pada tanggal 05-Oktober 2026</p>

                                <a href="{{ route('staff.dashboard') }}" class="w-full py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-black text-xs rounded-full shadow text-center">
                                    Done
                                </a>
                            </div>

                            <div class="h-2"></div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>
        </section>


        <!-- ========================================================================= -->
        <!-- ================= FLOW 3: REAL-TIME CLOCK TERMINAL & LIVE GPS MAP ======== -->
        <!-- ========================================================================= -->
        <section id="flow-3" class="flow-section space-y-5">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-cyan-500/20 text-cyan-400 border border-cyan-500/30 font-black text-sm flex items-center justify-center">3</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 3: Terminal Absensi Real-time & Geolocation Map</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-cyan-500/10 text-cyan-400">Staff & Finance Terminal</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Terminal presensi interaktif dengan visualisasi peta jalan Yogyakarta (Condongcatur), jam digital besar, tombol KELUAR/MASUK, dan riwayat kehadiran.</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">2 Mockup Screens</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-8 justify-items-center max-w-4xl mx-auto">

                <!-- [SCREEN 3.1: STAFF TERMINAL] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="terminal absensi staff barista diva cahya peta map jam 07:23 keluar riwayat">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">3.1 Terminal Karyawan (Diva Cahya)</span>
                        <a href="{{ route('attendance.terminal') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <!-- Header -->
                            <div class="bg-white rounded-2xl p-3 shadow-sm flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-9 h-9 rounded-full bg-neutral-200 overflow-hidden">
                                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <span class="text-[8px] font-black px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800">Staff</span>
                                        <h3 class="text-xs font-black text-neutral-900">Diva Cahya</h3>
                                        <span class="text-[9px] text-neutral-400 block">Minggu, 19 Juni</span>
                                    </div>
                                </div>
                                <span class="text-neutral-400 text-sm">⠇</span>
                            </div>

                            <!-- Map Snippet -->
                            <div class="w-full mt-2.5 rounded-2xl overflow-hidden border border-white/60 shadow-md relative bg-[#E5E3DF] h-32">
                                <svg class="w-full h-full object-cover" viewBox="0 0 340 150" fill="none">
                                    <rect width="340" height="150" fill="#F4F3F0"/>
                                    <rect x="180" y="20" width="85" height="40" rx="6" fill="#C8E6C9" opacity="0.6"/>
                                    <text x="188" y="42" font-size="8" fill="#2E7D32" font-weight="bold">Kolam Renang Aria</text>
                                    <path d="M -10 30 L 350 30" stroke="#FFFFFF" stroke-width="8"/>
                                    <path d="M -10 90 L 350 90" stroke="#FFFFFF" stroke-width="12"/>
                                    <path d="M -10 90 L 350 90" stroke="#FFE082" stroke-width="4"/>
                                    <path d="M 60 -10 L 60 160" stroke="#FFFFFF" stroke-width="8"/>
                                    <path d="M 220 -10 L 220 160" stroke="#FFFFFF" stroke-width="7"/>
                                    <g transform="translate(160, 65)">
                                        <path d="M 12 0 C 5.37 0 0 5.37 0 12 C 0 21 12 30 12 30 C 12 30 24 21 24 12 C 24 5.37 18.63 0 12 0 Z" fill="#E53935"/>
                                        <circle cx="12" cy="11" r="5" fill="#FFFFFF"/>
                                        <text x="28" y="14" font-size="7.5" font-weight="bold" fill="#212121">Kopi CaraKita</text>
                                    </g>
                                </svg>
                            </div>

                            <!-- Clock & Exit Button -->
                            <div class="flex flex-col items-center my-2">
                                <div class="text-3xl font-black text-neutral-950">07:23 AM</div>
                                <a href="{{ route('attendance.scan') }}" class="w-48 py-2.5 mt-1.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-black text-xs rounded-full shadow text-center uppercase tracking-wider flex items-center justify-center gap-1.5">
                                    <span>🚪</span>
                                    <span>KELUAR</span>
                                </a>
                                <span class="text-[9px] font-semibold text-neutral-800 mt-1">📍 Lokasi anda saat ini: Kantor</span>
                            </div>

                            <!-- Riwayat Cards -->
                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black text-neutral-900">Riwayat Absensi</h4>
                                <div class="p-2 bg-white/90 rounded-xl text-[10px] flex items-center justify-between">
                                    <span class="font-bold text-neutral-800">Kamis, 14 Des 2022 : 15:56</span>
                                    <div class="flex gap-1">
                                        <span class="px-1.5 py-0.5 bg-pink-100 text-pink-600 rounded-full font-bold text-[8px]">Pending</span>
                                        <span class="px-1.5 py-0.5 bg-teal-100 text-teal-600 rounded-full font-bold text-[8px]">Absen Masuk</span>
                                    </div>
                                </div>
                                <div class="p-2 bg-white/90 rounded-xl text-[10px] flex items-center justify-between">
                                    <span class="font-bold text-neutral-800">Kamis, 14 Des 2022 : 15:56</span>
                                    <div class="flex gap-1">
                                        <span class="px-1.5 py-0.5 bg-pink-100 text-pink-600 rounded-full font-bold text-[8px]">Pending</span>
                                        <span class="px-1.5 py-0.5 bg-teal-100 text-teal-600 rounded-full font-bold text-[8px]">Absen Keluar</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 3.2: FINANCE TERMINAL] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="terminal finance fransiskus herdyan map clock keluar riwayat">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">3.2 Terminal Finance (Fransiskus)</span>
                        <a href="{{ route('finance.terminal') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <div class="bg-white rounded-2xl p-3 shadow-sm flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-9 h-9 rounded-full bg-neutral-200 overflow-hidden">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <span class="text-[8px] font-black px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-900">Finance</span>
                                        <h3 class="text-xs font-black text-neutral-900">Fransiskus Herdyan</h3>
                                        <span class="text-[9px] text-neutral-400 block">Minggu, 19 Juni</span>
                                    </div>
                                </div>
                                <span class="text-neutral-400 text-sm">⠇</span>
                            </div>

                            <div class="w-full mt-2.5 rounded-2xl overflow-hidden border border-white/60 shadow-md relative bg-[#E5E3DF] h-32">
                                <svg class="w-full h-full object-cover" viewBox="0 0 340 150" fill="none">
                                    <rect width="340" height="150" fill="#F4F3F0"/>
                                    <rect x="180" y="20" width="85" height="40" rx="6" fill="#C8E6C9" opacity="0.6"/>
                                    <text x="188" y="42" font-size="8" fill="#2E7D32" font-weight="bold">Kolam Renang Aria</text>
                                    <path d="M -10 30 L 350 30" stroke="#FFFFFF" stroke-width="8"/>
                                    <path d="M -10 90 L 350 90" stroke="#FFFFFF" stroke-width="12"/>
                                    <path d="M -10 90 L 350 90" stroke="#FFE082" stroke-width="4"/>
                                    <g transform="translate(160, 65)">
                                        <path d="M 12 0 C 5.37 0 0 5.37 0 12 C 0 21 12 30 12 30 C 12 30 24 21 24 12 C 24 5.37 18.63 0 12 0 Z" fill="#E53935"/>
                                        <circle cx="12" cy="11" r="5" fill="#FFFFFF"/>
                                        <text x="28" y="14" font-size="7.5" font-weight="bold" fill="#212121">Kopi CaraKita</text>
                                    </g>
                                </svg>
                            </div>

                            <div class="flex flex-col items-center my-2">
                                <div class="text-3xl font-black text-neutral-950">07:23 AM</div>
                                <a href="{{ route('attendance.scan') }}" class="w-48 py-2.5 mt-1.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-black text-xs rounded-full shadow text-center uppercase tracking-wider flex items-center justify-center gap-1.5">
                                    <span>🚪</span>
                                    <span>KELUAR</span>
                                </a>
                                <span class="text-[9px] font-semibold text-neutral-800 mt-1">📍 Lokasi anda saat ini: Kantor</span>
                            </div>

                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black text-neutral-900">Riwayat Absensi</h4>
                                <div class="p-2 bg-white/90 rounded-xl text-[10px] flex items-center justify-between">
                                    <span class="font-bold text-neutral-800">Kamis, 14 Des 2022 : 15:56</span>
                                    <div class="flex gap-1">
                                        <span class="px-1.5 py-0.5 bg-pink-100 text-pink-600 rounded-full font-bold text-[8px]">Pending</span>
                                        <span class="px-1.5 py-0.5 bg-teal-100 text-teal-600 rounded-full font-bold text-[8px]">Absen Masuk</span>
                                    </div>
                                </div>
                                <div class="p-2 bg-white/90 rounded-xl text-[10px] flex items-center justify-between">
                                    <span class="font-bold text-neutral-800">Kamis, 14 Des 2022 : 15:56</span>
                                    <div class="flex gap-1">
                                        <span class="px-1.5 py-0.5 bg-pink-100 text-pink-600 rounded-full font-bold text-[8px]">Pending</span>
                                        <span class="px-1.5 py-0.5 bg-teal-100 text-teal-600 rounded-full font-bold text-[8px]">Absen Keluar</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>
        </section>


        <!-- ========================================================================= -->
        <!-- ================= FLOW 4: OWNER & MANAJEMEN DATA KARYAWAN ================ -->
        <!-- ========================================================================= -->
        <section id="flow-4" class="flow-section space-y-5">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-purple-500/20 text-purple-400 border border-purple-500/30 font-black text-sm flex items-center justify-center">4</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 4: Owner & Manajemen Data Karyawan</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-500/10 text-purple-400">Owner / Superadmin</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Pusat kendali Owner: navigasi riwayat surat izin/lampiran, rekap presensi, serta pengelolaan daftar staf (tambah, ubah, hapus karyawan).</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">2 Mockup Screens</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-8 justify-items-center max-w-4xl mx-auto">

                <!-- [SCREEN 4.1: OWNER DASHBOARD WITH BUG FIX] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="owner dashboard fransiskus herdyan riwayat lampiran rekap presensi">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">4.1 Menu Utama Owner</span>
                        <a href="{{ route('owner.dashboard') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <!-- Search & Title -->
                            <div class="w-full">
                                <div class="relative flex items-center mb-1">
                                    <span class="absolute left-3 text-neutral-400">🔍</span>
                                    <input type="text" placeholder="Hinted search text" class="w-full pl-9 pr-4 py-2 bg-white text-xs rounded-full shadow-xs" readonly>
                                </div>
                                <p class="text-[11px] font-bold text-center text-neutral-900 mt-2">Aplikasi Absensi Coffee Cara Kita</p>
                            </div>

                            <!-- Profile Card -->
                            <div class="bg-white rounded-3xl p-4 shadow-md flex items-center space-x-3.5 my-2">
                                <div class="w-14 h-14 rounded-2xl bg-neutral-100 overflow-hidden shrink-0 border border-neutral-200">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=120&auto=format&fit=crop&q=80" alt="Fransiskus" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-neutral-400 block">Selamat Datang,</span>
                                    <h3 class="text-sm font-black text-neutral-900 leading-tight">Fransiskus Herdyan</h3>
                                    <span class="text-[10px] text-amber-700 font-bold block mt-0.5">Owner</span>
                                </div>
                            </div>

                            <!-- Action Cards (FIXED FROM OVERLAPPING TEXT BUG) -->
                            <div class="grid grid-cols-2 gap-3 my-auto">
                                <!-- Card 1 -->
                                <a href="{{ route('owner.leave-history') }}" class="p-4 bg-white rounded-3xl shadow-md flex flex-col items-center text-center transition group">
                                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-xl mb-2">
                                        📋
                                    </div>
                                    <span class="text-xs font-black text-neutral-900 leading-tight">Riwayat Lampiran</span>
                                    <span class="text-[9px] text-neutral-400 mt-0.5">Absensi Staf</span>
                                </a>

                                <!-- Card 2 (Cleanly separated) -->
                                <a href="{{ route('owner.employees') }}" class="p-4 bg-white rounded-3xl shadow-md flex flex-col items-center text-center transition group">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-2">
                                        👥
                                    </div>
                                    <span class="text-xs font-black text-neutral-900 leading-tight">Data Karyawan</span>
                                    <span class="text-[9px] text-neutral-400 mt-0.5">Manajemen Staf</span>
                                </a>
                            </div>

                            <!-- Bottom Note -->
                            <div class="text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-white/70 text-neutral-900 rounded-full text-[10px] font-bold">
                                    <span>✓</span>
                                    <span>Bug Teks Menimpa Telah Diperbaiki</span>
                                </span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 4.2: DATA KARYAWAN LIST] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="data karyawan list diva syahla karin florenzha anita edit delete">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">4.2 Kelola Data Karyawan</span>
                        <a href="{{ route('owner.employees') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <!-- Search -->
                            <div class="relative flex items-center mb-1">
                                <span class="absolute left-3 text-neutral-400">🔍</span>
                                <input type="text" placeholder="Hinted search text" class="w-full pl-9 pr-4 py-2 bg-white text-xs rounded-full shadow-xs" readonly>
                            </div>

                            <!-- Title Pill & Add Button -->
                            <div class="flex flex-col items-center my-3 space-y-2">
                                <div class="px-5 py-1 bg-white rounded-full text-xs font-black text-neutral-900 shadow-xs">
                                    Data Karyawan
                                </div>
                                <a href="{{ route('owner.employees') }}" class="px-4 py-1.5 bg-neutral-950 text-white rounded-full text-xs font-black shadow-md flex items-center gap-1">
                                    <span>+</span>
                                    <span>Data Karyawan</span>
                                </a>
                            </div>

                            <!-- Employee List Cards (Preview 4 + Lihat Semua) -->
                            <div class="space-y-2 overflow-y-auto no-scrollbar flex-1 pb-1">
                                <div class="w-full py-2.5 px-4 bg-white/95 rounded-full shadow-xs flex items-center justify-between text-xs font-bold text-neutral-900">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black flex items-center justify-center">D</span>
                                        <span>Diva Cahya</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-neutral-500">
                                        <span>✏️</span>
                                        <span>🗑️</span>
                                    </div>
                                </div>
                                <div class="w-full py-2.5 px-4 bg-white/95 rounded-full shadow-xs flex items-center justify-between text-xs font-bold text-neutral-900">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black flex items-center justify-center">S</span>
                                        <span>Syahla Ariska</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-neutral-500">
                                        <span>✏️</span>
                                        <span>🗑️</span>
                                    </div>
                                </div>
                                <div class="w-full py-2.5 px-4 bg-white/95 rounded-full shadow-xs flex items-center justify-between text-xs font-bold text-neutral-900">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black flex items-center justify-center">K</span>
                                        <span>Karin Dita</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-neutral-500">
                                        <span>✏️</span>
                                        <span>🗑️</span>
                                    </div>
                                </div>
                                <div class="w-full py-2.5 px-4 bg-white/95 rounded-full shadow-xs flex items-center justify-between text-xs font-bold text-neutral-900">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black flex items-center justify-center">F</span>
                                        <span>Florenzha</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-neutral-500">
                                        <span>✏️</span>
                                        <span>🗑️</span>
                                    </div>
                                </div>

                                <!-- Compact "+ 6 Karyawan Lainnya" Pill -->
                                <a href="{{ route('owner.employees') }}" class="w-full py-2 px-3 bg-white/70 hover:bg-white text-neutral-900 rounded-full shadow-2xs text-[11px] font-black tracking-wider flex items-center justify-center gap-1.5 border border-white/60 transition mt-1">
                                    <span>👥</span>
                                    <span>Lihat Semua Karyawan (10) ➔</span>
                                </a>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>
        </section>


        <!-- ========================================================================= -->
        <!-- ================= FLOW 5: RIWAYAT, PENGAJUAN & APPROVAL ABSENSI ========== -->
        <!-- ========================================================================= -->
        <section id="flow-5" class="flow-section space-y-5">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-400 border border-rose-500/30 font-black text-sm flex items-center justify-center">5</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 5: Riwayat, Informasi Pengajuan & Persetujuan Absensi</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-400">Persetujuan & Detail Profil</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Daftar lampiran permohonan izin/absen, formulir persetujuan (Disetujui/Tolak), rincian profil pemohon, serta status alternatif staf baru.</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">4 Mockup Screens</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 justify-items-center">

                <!-- [SCREEN 5.1: RIWAYAT LAMPIRAN ABSENSI LIST] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="riwayat lampiran absensi pending absen keluar masuk daftar tiket">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">5.1 Riwayat Lampiran</span>
                        <a href="{{ route('owner.leave-history') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <div class="text-center mb-3">
                                <h3 class="text-xs font-black text-neutral-950 uppercase tracking-wider">Riwayat Lampiran Absensi</h3>
                            </div>

                            <div class="space-y-2 overflow-y-auto no-scrollbar flex-1 pb-2">
                                @for($i = 0; $i < 6; $i++)
                                <div class="p-2.5 bg-orange-400/40 border border-white/20 rounded-2xl flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-white text-purple-600 flex items-center justify-center shrink-0">
                                        📄
                                    </div>
                                    <div class="flex-1">
                                        <span class="text-[10px] font-bold text-neutral-900 block">Kamis, 14 Desember 2022 : 15:56</span>
                                        <div class="flex gap-1.5 mt-0.5">
                                            <span class="px-2 py-0.2 bg-pink-100 text-pink-700 rounded-full text-[8px] font-black">Pending</span>
                                            <span class="px-2 py-0.2 bg-cyan-200 text-teal-800 rounded-full text-[8px] font-black">Absen Keluar</span>
                                        </div>
                                    </div>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 5.2: INFORMASI PENGAJUAN & APPROVAL] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="informasi pengajuan absensi approval disetujui condongcatur waktu">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">5.2 Pengajuan & Approval</span>
                        <a href="{{ route('owner.leave-approvals') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <div class="text-center mb-2">
                                <h3 class="text-xs font-black text-neutral-950 uppercase tracking-wider">Informasi Pengajuan Absensi</h3>
                            </div>

                            <div class="space-y-4 overflow-y-auto no-scrollbar flex-1 pb-2">
                                <!-- Card 1 -->
                                <div class="space-y-1.5 border-b border-neutral-900/15 pb-3">
                                    <div class="border-b border-neutral-900/20 pb-0.5">
                                        <h4 class="text-xs font-black text-neutral-950">Kamis, 15 Desember 2022</h4>
                                    </div>
                                    <p class="text-[10px] font-semibold text-neutral-800">Divacahya@gmail.com</p>
                                    <div class="flex items-center gap-1 text-[10px] font-bold text-neutral-900">
                                        <span>⏰ 16:57:04</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-[9px] text-neutral-900 font-medium">
                                        <span>📍 Jln.cendrawasih NO.193B,Sanggarahan,condongcatur</span>
                                    </div>

                                    <div class="p-2 bg-orange-400/40 rounded-xl flex items-center justify-between mt-1">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-8 h-8 rounded-lg bg-neutral-200 overflow-hidden">
                                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80&auto=format&fit=crop&q=80" alt="Diva" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <span class="text-[8px] text-neutral-700 block">Keterangan</span>
                                                <span class="text-[10px] font-black text-neutral-900">sudah absen</span>
                                            </div>
                                        </div>
                                        <button class="px-3 py-1 bg-[#0084FF] text-white rounded-full text-[10px] font-black shadow">Disetujui</button>
                                    </div>
                                </div>

                                <!-- Card 2 -->
                                <div class="space-y-1.5 border-b border-neutral-900/15 pb-3">
                                    <div class="border-b border-neutral-900/20 pb-0.5">
                                        <h4 class="text-xs font-black text-neutral-950">Jum'at, 16 Desember 2022</h4>
                                    </div>
                                    <p class="text-[10px] font-semibold text-neutral-800">Syahlaariska@gmail.com</p>
                                    <div class="flex items-center gap-1 text-[10px] font-bold text-neutral-900">
                                        <span>⏰ 16:57:04</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-[9px] text-neutral-900 font-medium">
                                        <span>📍 Jln.cendrawasih NO.193B,Sanggarahan,condongcatur</span>
                                    </div>

                                    <div class="p-2 bg-orange-400/40 rounded-xl flex items-center justify-between mt-1">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-8 h-8 rounded-lg bg-neutral-200 overflow-hidden">
                                                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=80&auto=format&fit=crop&q=80" alt="Syahla" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <span class="text-[8px] text-neutral-700 block">Keterangan</span>
                                                <span class="text-[10px] font-black text-neutral-900">sudah absen</span>
                                            </div>
                                        </div>
                                        <button class="px-3 py-1 bg-[#0084FF] text-white rounded-full text-[10px] font-black shadow">Disetujui</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 5.3: DETAIL LAMPIRAN PROFIL] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="detail lampiran florenzha kontak social facebook telepon instagram persetujuan">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">5.3 Detail Profil Lampiran</span>
                        <a href="{{ route('owner.leave-detail') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-3 pb-6">
                            <div class="text-center mb-1">
                                <h3 class="text-xs font-black text-neutral-950 uppercase tracking-wider">Riwayat Lampiran Absensi</h3>
                            </div>

                            <!-- Avatar & Social Icons -->
                            <div class="flex flex-col items-center text-center my-1">
                                <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-white shadow">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" alt="Fransiskus" class="w-full h-full object-cover">
                                </div>
                                <span class="text-[10px] font-black text-neutral-950 mt-1">Fransiskusherdyan@gmail.com</span>

                                <div class="flex items-center space-x-3 mt-2">
                                    <div class="flex flex-col items-center"><div class="w-7 h-7 rounded-full bg-[#1877F2] text-white text-[10px] font-bold flex items-center justify-center">f</div><span class="text-[8px] text-neutral-800">Facebook</span></div>
                                    <div class="flex flex-col items-center"><div class="w-7 h-7 rounded-full bg-[#25D366] text-white text-[10px] font-bold flex items-center justify-center">📞</div><span class="text-[8px] text-neutral-800">Telepon</span></div>
                                    <div class="flex flex-col items-center"><div class="w-7 h-7 rounded-full bg-white text-red-500 text-[10px] font-bold flex items-center justify-center border">G</div><span class="text-[8px] text-neutral-800">Google</span></div>
                                    <div class="flex flex-col items-center"><div class="w-7 h-7 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">📷</div><span class="text-[8px] text-neutral-800">Instagram</span></div>
                                </div>
                            </div>

                            <!-- Detail Fields -->
                            <div class="space-y-1.5 text-[10px] overflow-y-auto no-scrollbar flex-1 pt-1 pb-2">
                                <div>
                                    <span class="font-black text-neutral-950 block">Nama Perusahaan</span>
                                    <div class="px-3 py-1.5 bg-white rounded-lg font-semibold text-neutral-800">Florenzha Joanne Franqoise soares</div>
                                </div>
                                <div>
                                    <span class="font-black text-neutral-950 block">Email</span>
                                    <div class="px-3 py-1.5 bg-white rounded-lg font-semibold text-neutral-800">Florenzha@gmail.com</div>
                                </div>
                                <div>
                                    <span class="font-black text-neutral-950 block">Telepon</span>
                                    <div class="px-3 py-1.5 bg-white rounded-lg font-semibold text-neutral-800">08525524526</div>
                                </div>
                                <div>
                                    <span class="font-black text-neutral-950 block">Alamat</span>
                                    <div class="px-3 py-1.5 bg-white rounded-lg font-semibold text-neutral-800">Jln. Pembangunan Lama no. 70 Blok 7A</div>
                                </div>
                                <div>
                                    <span class="font-black text-neutral-950 block">Pemberi Persetujuan</span>
                                    <div class="px-3 py-1.5 bg-white rounded-lg font-semibold text-neutral-800">Fransiskusherdyan@gmail.com</div>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 5.4 / BONUS: ZEINT ALTERNATIVE STAFF STATE] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="zeint staff alternatif akun baru belum registrasi wajah">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300">5.4 State Staf Baru (zeint)</span>
                        <span class="text-[10px] text-amber-400 font-bold bg-amber-400/10 px-2 py-0.5 rounded">Variant Mockup</span>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900">
                        <div class="w-full h-full brand-gradient flex flex-col justify-between px-5 pt-4 pb-6">
                            <div class="w-full">
                                <div class="relative flex items-center mb-1">
                                    <span class="absolute left-3 text-neutral-400">🔍</span>
                                    <input type="text" placeholder="Hinted search text" class="w-full pl-9 pr-4 py-2 bg-white text-xs rounded-full shadow-xs" readonly>
                                </div>
                                <p class="text-[11px] font-bold text-center text-neutral-900 mt-2">Aplikasi Absensi Coffee Cara Kita</p>
                            </div>

                            <div class="bg-white rounded-3xl p-4 shadow-md flex items-center space-x-3.5 my-2">
                                <div class="w-14 h-14 rounded-2xl bg-neutral-100 flex items-center justify-center text-xl shrink-0 border border-neutral-200">
                                    👤
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-neutral-400 block">Selamat Datang,</span>
                                    <h3 class="text-sm font-black text-neutral-900 leading-tight">zeint</h3>
                                    <span class="text-[10px] text-neutral-500 font-semibold block mt-0.5">Barista Junior</span>
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl p-4 shadow-md space-y-2">
                                <div class="flex items-center justify-between border-b border-neutral-100 pb-2">
                                    <div>
                                        <h4 class="text-xs font-black text-neutral-900">Status Hari Ini</h4>
                                        <span class="text-[9px] text-neutral-400">Senin, 5 Oktober 2026</span>
                                    </div>
                                    <span class="text-[9px] font-black text-red-500 text-right">Anda Belum<br>Registrasi Wajah<br><span class="text-[8px] text-neutral-400">--:--</span></span>
                                </div>
                                <div class="flex items-center justify-between text-xs pt-1">
                                    <span class="text-neutral-700 font-bold flex items-center gap-1">➔ Absen Masuk</span>
                                    <span class="text-neutral-700 font-bold flex items-center gap-1">➔ Absen Keluar</span>
                                </div>
                            </div>

                            <div class="w-full flex justify-center my-3">
                                <div class="w-28 h-28 bg-white rounded-3xl shadow-lg border border-white/80 flex flex-col items-center justify-center p-2 text-center">
                                    <span class="text-3xl mb-1">😊</span>
                                    <span class="text-[11px] font-black text-neutral-900">Registrasi Wajah</span>
                                </div>
                            </div>

                            <div class="h-2"></div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>
        </section>

    </div>

    <!-- ================= CLIENT MODAL INSPECT (ZOOM PREVIEW) ================= -->
    <div id="inspectModal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4 hidden">
        <div class="relative max-w-lg w-full flex flex-col items-center">
            <button onclick="closeInspectModal()" class="absolute -top-10 right-0 text-white hover:text-amber-400 font-bold text-sm bg-neutral-800 px-3 py-1 rounded-full">
                ✕ Tutup
            </button>
            <div id="inspectTarget" class="w-full flex justify-center"></div>
        </div>
    </div>

</div>

<!-- ================= INTERACTIVE JAVASCRIPT LOGIC ================= -->
<script>
    let currentZoom = 1.0;

    // Zoom Functions
    function adjustZoom(delta) {
        currentZoom = Math.min(Math.max(0.6, currentZoom + delta), 1.5);
        updateZoom();
    }

    function resetZoom() {
        currentZoom = 1.0;
        updateZoom();
    }

    function updateZoom() {
        const canvas = document.getElementById('zoomableCanvas');
        canvas.style.transform = `scale(${currentZoom})`;
        document.getElementById('zoomLabel').innerText = `${Math.round(currentZoom * 100)}%`;
    }

    // Switch Layout Mode: Flow vs Grid
    function switchLayoutMode(mode) {
        const btnFlow = document.getElementById('btnModeFlow');
        const btnGrid = document.getElementById('btnModeGrid');
        const sections = document.querySelectorAll('.flow-section');

        if (mode === 'grid') {
            btnGrid.className = 'px-3 py-1 rounded-lg font-bold transition bg-amber-400 text-black shadow-sm';
            btnFlow.className = 'px-3 py-1 rounded-lg font-bold transition text-neutral-400 hover:text-white';
            // Grid styling
            sections.forEach(s => s.classList.remove('space-y-5'));
        } else {
            btnFlow.className = 'px-3 py-1 rounded-lg font-bold transition bg-amber-400 text-black shadow-sm';
            btnGrid.className = 'px-3 py-1 rounded-lg font-bold transition text-neutral-400 hover:text-white';
            sections.forEach(s => s.classList.add('space-y-5'));
        }
    }

    // Filter by Flow Tab
    function filterFlow(flowId, btn) {
        document.querySelectorAll('.flow-pill').forEach(p => {
            p.className = 'flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800';
        });
        btn.className = 'flow-pill px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-black shadow-sm transition';

        const sections = document.querySelectorAll('.flow-section');
        if (flowId === 'all') {
            sections.forEach(s => s.style.display = 'block');
        } else {
            sections.forEach(s => {
                s.style.display = (s.id === flowId) ? 'block' : 'none';
            });
        }
    }

    // Keyword Search
    document.getElementById('filterKeyword')?.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.mockup-card');
        
        cards.forEach(card => {
            const keywords = (card.getAttribute('data-keywords') || '') + ' ' + card.innerText.toLowerCase();
            if (keywords.includes(query)) {
                card.style.display = 'flex';
                card.classList.remove('opacity-20');
            } else {
                if (query.length > 0) {
                    card.style.display = 'none';
                } else {
                    card.style.display = 'flex';
                }
            }
        });
    });

    // Close Inspect Modal on ESC
    window.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeInspectModal();
    });

    function closeInspectModal() {
        document.getElementById('inspectModal').classList.add('hidden');
    }
</script>
@endsection