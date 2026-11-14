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
                Semua (26 Layar)
            </button>
            <button type="button" onclick="filterFlow('flow-1', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                🚀 Flow 1: Onboarding & Auth (4)
            </button>
            <button type="button" onclick="filterFlow('flow-2', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                ☕ Flow 2: Presensi Barista / Staff (8 Layar)
            </button>
            <button type="button" onclick="filterFlow('flow-3', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                📍 Flow 3: Terminal Map & Jam (2)
            </button>
            <button type="button" onclick="filterFlow('flow-4', this)" class="flow-pill px-3 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-neutral-300 hover:bg-neutral-800 transition border border-neutral-800">
                👑 Flow 4: Owner & Manajemen (8 Layar)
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
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="splash home brand logo hadir tersenyum mulai bekerja">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase">SPLASH SCREEN</span>
                        <a href="{{ route('splash') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-[#F99C19] flex flex-col justify-between items-center relative overflow-hidden select-none">
                            <!-- Hand-drawn Quote -->
                            <div class="w-full px-6 pt-10 text-center z-10 flex flex-col items-center">
                                <h1 class="font-hand text-2xl text-white font-bold tracking-wider leading-relaxed drop-shadow-xs">
                                    HADIR. TERSENYUM.<br>
                                    MULAI BEKERJA.
                                </h1>
                            </div>

                            <!-- Bottom Cups & Hands Illustration -->
                            <div class="w-full flex justify-center items-end mt-auto z-10">
                                <img src="{{ asset('images/splash-illustration.png') }}" 
                                     alt="Hadir Tersenyum Mulai Bekerja" 
                                     class="w-full max-w-[320px] object-contain drop-shadow-md pointer-events-none select-none">
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 1.2: WELCOME] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="welcome role login as owner staff attendance system">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase">WELCOME</span>
                        <a href="{{ route('select-role') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full welcome-gradient flex flex-col justify-between items-center relative overflow-hidden select-none">
                            <!-- Top Floating Cups -->
                            <div class="w-full flex justify-center items-center pt-5 z-10">
                                <img src="{{ asset('images/welcome-cups.png') }}" 
                                     alt="Carakita Coffee Cups" 
                                     class="w-40 object-contain drop-shadow-xs pointer-events-none select-none">
                            </div>

                            <!-- Center Content: Title & Buttons -->
                            <div class="w-full px-6 flex flex-col items-center text-center z-10 my-auto py-2">
                                <h1 class="text-sm font-black text-neutral-950 tracking-wider uppercase leading-snug">
                                    WELCOME TO<br>
                                    CARAKITA COFFEE<br>
                                    ATTENDANCE SYSTEM
                                </h1>

                                <p class="text-xs font-semibold text-neutral-800 mt-5 mb-2">
                                    Log in as?
                                </p>

                                <!-- OWNER & STAFF Orange Rounded Pill Buttons -->
                                <div class="w-full max-w-[260px] flex flex-col space-y-3 mt-1">
                                    <a href="{{ route('login', ['role' => 'owner']) }}" 
                                       class="w-full py-2.5 bg-[#F99C19] hover:bg-[#E28608] text-white font-black text-xs tracking-widest rounded-full shadow-md text-center transition">
                                        OWNER
                                    </a>
                                    <a href="{{ route('login', ['role' => 'staff']) }}" 
                                       class="w-full py-2.5 bg-[#F99C19] hover:bg-[#E28608] text-white font-black text-xs tracking-widest rounded-full shadow-md text-center transition">
                                        STAFF
                                    </a>
                                </div>
                            </div>
                            <div class="h-4"></div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 1.3: SIGN UP] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="signup create account register username email password google">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase">SIGN UP</span>
                        <a href="{{ route('register') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-[#F99C19] flex flex-col justify-between relative select-none">
                            <!-- Top Brand Logo -->
                            <div class="w-full flex justify-center items-center pt-2 pb-4 shrink-0">
                                <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-85" />
                            </div>

                            <!-- White Card Container -->
                            <div class="flex-1 bg-white rounded-t-[36px] shadow-2xl px-6 pt-5 pb-3 flex flex-col justify-between">
                                <div>
                                    <h1 class="text-xl font-bold text-neutral-900 tracking-tight">
                                        Create <span class="text-[#F99C19]">Account</span>
                                    </h1>
                                    <p class="text-[11px] text-neutral-500 mt-0.5 leading-tight">
                                        Enter your information below or sign up using your Google account.
                                    </p>

                                    <!-- Form Inputs Preview -->
                                    <div class="mt-4 space-y-2.5">
                                        <!-- Username -->
                                        <div class="w-full px-3 py-2.5 bg-white border border-neutral-300 rounded-xl flex items-center space-x-2.5">
                                            <svg class="w-4 h-4 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span class="text-xs text-neutral-400 font-normal">Username</span>
                                        </div>

                                        <!-- Email Address -->
                                        <div class="w-full px-3 py-2.5 bg-white border border-neutral-300 rounded-xl flex items-center space-x-2.5">
                                            <svg class="w-4 h-4 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-xs text-neutral-400 font-normal">Email Address</span>
                                        </div>

                                        <!-- Password -->
                                        <div class="w-full px-3 py-2.5 bg-white border border-neutral-300 rounded-xl flex items-center space-x-2.5">
                                            <svg class="w-4 h-4 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                            </svg>
                                            <span class="text-xs text-neutral-400 font-normal">Password</span>
                                        </div>

                                        <!-- Continue Button -->
                                        <div class="pt-1">
                                            <a href="{{ route('register') }}" class="block w-full py-2.5 bg-[#F99C19] hover:bg-[#E28608] text-white font-bold text-xs tracking-wide rounded-xl shadow-md text-center">
                                                Continue
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <div class="mt-3.5 relative flex items-center justify-center">
                                        <div class="border-t border-neutral-200 w-full"></div>
                                        <span class="bg-white px-2.5 text-[10px] text-neutral-400 font-medium whitespace-nowrap">
                                            Or signup with
                                        </span>
                                        <div class="border-t border-neutral-200 w-full"></div>
                                    </div>

                                    <!-- Google Icon -->
                                    <div class="mt-2.5 flex justify-center">
                                        <div class="w-9 h-9 rounded-full border border-neutral-200 flex items-center justify-center shadow-xs">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24">
                                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer -->
                                <div class="text-center text-[11px] text-neutral-500 pt-3">
                                    Already have an account? <a href="{{ route('login') }}" class="font-bold text-[#F99C19]">Login</a>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [SCREEN 1.4: LOGIN] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="login welcome back masuk email password continue google">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase">LOGIN</span>
                        <a href="{{ route('login') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Buka Langsung ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-[#F99C19] flex flex-col justify-between relative select-none">
                            <!-- Top Brand Logo -->
                            <div class="w-full flex justify-center items-center pt-2 pb-4 shrink-0">
                                <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-85" />
                            </div>

                            <!-- White Card Container -->
                            <div class="flex-1 bg-white rounded-t-[36px] shadow-2xl px-6 pt-5 pb-3 flex flex-col justify-between">
                                <div>
                                    <h1 class="text-xl font-bold text-neutral-900 tracking-tight">
                                        Welcome <span class="text-[#F99C19]">Back</span>
                                    </h1>
                                    <p class="text-[11px] text-neutral-500 mt-0.5 leading-tight">
                                        We missed you! Login to continue your journey with us.
                                    </p>

                                    <!-- Form Inputs Preview -->
                                    <div class="mt-4 space-y-2.5">
                                        <!-- Email Address -->
                                        <div class="w-full px-3 py-2.5 bg-white border border-neutral-300 rounded-xl flex items-center space-x-2.5">
                                            <svg class="w-4 h-4 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-xs text-neutral-400 font-normal">Email Address</span>
                                        </div>

                                        <!-- Password -->
                                        <div class="w-full px-3 py-2.5 bg-white border border-neutral-300 rounded-xl flex items-center space-x-2.5">
                                            <svg class="w-4 h-4 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                            </svg>
                                            <span class="text-xs text-neutral-400 font-normal">Password</span>
                                        </div>

                                        <!-- Forgot Password Link -->
                                        <div class="pt-0.5">
                                            <a href="#" class="text-[11px] font-semibold text-[#F99C19] hover:underline">
                                                Forgot Password?
                                            </a>
                                        </div>

                                        <!-- Continue Button -->
                                        <div class="pt-1">
                                            <a href="{{ route('login') }}" class="block w-full py-2.5 bg-[#F99C19] hover:bg-[#E28608] text-white font-bold text-xs tracking-wide rounded-xl shadow-md text-center">
                                                Continue
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Divider -->
                                    <div class="mt-3.5 relative flex items-center justify-center">
                                        <div class="border-t border-neutral-200 w-full"></div>
                                        <span class="bg-white px-2.5 text-[10px] text-neutral-400 font-medium whitespace-nowrap">
                                            Or login with
                                        </span>
                                        <div class="border-t border-neutral-200 w-full"></div>
                                    </div>

                                    <!-- Google Icon -->
                                    <div class="mt-2.5 flex justify-center">
                                        <div class="w-9 h-9 rounded-full border border-neutral-200 flex items-center justify-center shadow-xs">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24">
                                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer -->
                                <div class="text-center text-[11px] text-neutral-500 pt-3">
                                    Doesnot have an account? <a href="{{ route('register') }}" class="font-bold text-[#F99C19]">Signup</a>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>
        </section>


        <!-- ========================================================================= -->
        <!-- ================= FLOW 2: STAFF ATTENDANCE & BARISTA SYSTEM (8 SCREENS) === -->
        <!-- ========================================================================= -->
        <section id="flow-2" class="flow-section space-y-6">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-orange-500/20 text-orange-400 border border-orange-500/30 font-black text-sm flex items-center justify-center">2</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 2: Presensi Barista / Staff & Face Biometric AI</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-orange-500/10 text-orange-400">Staff / Barista</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Layar beranda staf (tidak aktif & aktif), pemindai kamera wajah, presensi sukses, peta lokasi kedai, catatan coming soon, kalender riwayat, dan profil staf.</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">8 Mockup Screens</span>
            </div>

            <!-- ROW 1: 6 Mockup Screens matching user Figma screenshot -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 justify-items-center">

                <!-- [2.1: HOMEPAGE STAFF (TIDAK AKTIF)] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="homepage staff barista diva cahya tidak aktif menu presensi catatan jadwal">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">HOMEPAGE STAFF</span>
                        <a href="{{ route('staff.dashboard') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <!-- Header: Logo + Bell -->
                            <div class="flex items-center justify-between pb-2">
                                <span class="font-hand text-xl font-bold text-[#F99C19]">Carakita</span>
                                <span class="text-amber-500 text-sm">🔔</span>
                            </div>

                            <!-- Barista Card (Tidak Aktif) -->
                            <div class="w-full rounded-2xl p-3 bg-gradient-to-b from-neutral-900 via-neutral-800 to-neutral-900 text-white shadow-xs flex flex-col items-center text-center relative overflow-hidden">
                                <div class="w-12 h-12 rounded-full border border-white/80 overflow-hidden mb-1.5 bg-neutral-700">
                                    <img src="{{ asset('images/avatar-diva.png') }}" alt="Diva" class="w-full h-full object-cover">
                                </div>
                                <h3 class="text-xs font-black text-white">Hello, DIVA CAHYA!</h3>
                                <p class="text-[10px] text-neutral-300">Full Time BAR</p>
                                <span class="mt-2 inline-block px-3 py-0.5 rounded-full text-[9px] font-bold bg-[#EF4444] text-white">
                                    TIDAK AKTIF
                                </span>
                            </div>

                            <!-- Date & Time -->
                            <div class="text-center py-1">
                                <span class="text-[9px] text-neutral-400">Senin, 11 November 2026 | 00:00:25 WIB</span>
                            </div>

                            <!-- Progress Card (8/24) -->
                            <div class="w-full rounded-xl border border-neutral-200 p-2.5 bg-white">
                                <div class="flex items-center justify-between text-[11px] font-bold text-neutral-800 mb-1.5">
                                    <span>KAMU SUDAH MASUK</span>
                                    <span class="text-[#F99C19]">8/24 hari</span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-neutral-900 overflow-hidden p-0.5">
                                    <div class="h-full rounded-full bg-[#F99C19]" style="width: 33.3%;"></div>
                                </div>
                                <div class="mt-2 flex justify-center">
                                    <span class="px-3 py-0.5 rounded-full text-[9px] font-bold bg-[#EF4444] text-white">
                                        BELUM MENCUKUPI
                                    </span>
                                </div>
                            </div>

                            <!-- Menu -->
                            <div class="w-full pt-2">
                                <span class="text-[10px] font-black text-neutral-800 uppercase block mb-1.5">Menu</span>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="p-2 rounded-xl bg-pink-50 border border-pink-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-purple-600 mb-0.5">😊</span>
                                        <span class="text-[9px] font-bold text-neutral-800">Presensi</span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-blue-50 border border-blue-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-blue-600 mb-0.5">📝</span>
                                        <span class="text-[9px] font-bold text-neutral-800">Catatan</span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-amber-50 border border-amber-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-orange-500 mb-0.5">📅</span>
                                        <span class="text-[9px] font-bold text-neutral-800">Jadwal</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-4 text-[9px]">
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>☑️</span>History</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>👤</span>Profil</span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [2.2: PRESENSI] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="presensi senyum ke kamera absensi selfie lingkaran">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">PRESENSI</span>
                        <a href="{{ route('attendance.scan') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-4 select-none relative">
                            <!-- Top Back Button -->
                            <div class="text-left">
                                <span class="text-[10px] font-semibold text-neutral-600">‹ Kembali</span>
                            </div>

                            <p class="text-[11px] font-semibold text-neutral-800 text-center py-1">
                                Senyum ke kamera untuk<br>mulai absensi
                            </p>

                            <!-- Camera Selfie Preview -->
                            <div class="relative w-full h-64 rounded-2xl overflow-hidden bg-neutral-900 my-auto flex items-center justify-center">
                                <img src="{{ asset('images/selfie-presensi.png') }}" alt="Selfie Presensi" class="w-full h-full object-cover">
                                <!-- Golden Circle Overlay with Silhouette -->
                                <div class="absolute w-28 h-28 rounded-full border-2 border-amber-300/80 flex items-center justify-center bg-black/10">
                                    <span class="text-white text-base">👤</span>
                                </div>
                            </div>

                            <!-- Shutter Button -->
                            <div class="flex justify-center pt-2">
                                <div class="w-11 h-11 rounded-full bg-neutral-800 text-white flex items-center justify-center shadow-lg">
                                    📷
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [2.3: PRESENSI SUKSES] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="presensi sukses semangat bekerja attendance successful anda masuk pukul 00:00 done map">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">PRESENSI SUKSES</span>
                        <a href="{{ route('attendance.success') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-3 pb-4 select-none relative">
                            <h2 class="text-xs font-black text-[#F99C19] uppercase tracking-wider text-center">
                                SEMANGAT BEKERJA
                            </h2>

                            <div class="rounded-2xl border border-neutral-200 p-3 text-center my-auto bg-white flex flex-col items-center">
                                <p class="text-[8px] text-neutral-400">Berhasil absensi pada tanggal 09 Oktober 2026</p>
                                
                                <div class="my-1.5 flex items-center justify-center">
                                    <div class="w-8 h-12 rounded-lg border border-neutral-700 bg-neutral-50 flex items-center justify-center">
                                        <span class="text-xs text-emerald-600 font-bold">✓</span>
                                    </div>
                                    <span class="text-lg ml-1">🏃</span>
                                </div>

                                <p class="text-[9px] font-bold text-neutral-800">attendance successful</p>
                                <p class="text-[8px] text-neutral-500">anda masuk pukul</p>
                                <div class="text-xl font-black text-neutral-950 my-0.5">00:00</div>

                                <!-- Mini Map Preview -->
                                <div class="w-full mt-1.5 pt-1 border-t border-neutral-100 text-left">
                                    <span class="text-[8px] font-bold text-neutral-700 block mb-0.5">Anda Berada Di</span>
                                    <div class="relative w-full h-14 rounded-lg overflow-hidden border border-neutral-200">
                                        <img src="{{ asset('images/map-carakita.png') }}" alt="Map" class="w-full h-full object-cover">
                                        <span class="absolute inset-0 flex items-center justify-center text-red-600 text-xs">📍</span>
                                    </div>
                                </div>

                                <div class="w-full pt-2">
                                    <div class="w-full py-1.5 bg-[#F99C19] text-white text-[10px] font-bold rounded-full text-center">
                                        Done
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [2.4: SHOW LOCATION] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="show location map peta kopi carakita condongcatur sleman yogyakarta">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">SHOW LOCATION</span>
                        <a href="{{ route('attendance.location') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full relative overflow-hidden select-none">
                            <img src="{{ asset('images/map-carakita.png') }}" alt="Peta Kopi Carakita" class="w-full h-full object-cover">
                            <!-- Floating Back Button -->
                            <div class="absolute top-8 left-3 z-10">
                                <span class="px-2.5 py-1 bg-[#F99C19] text-white text-[9px] font-bold rounded-full shadow-md">
                                    ‹ Kembali
                                </span>
                            </div>
                            <!-- Center Marker -->
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center pointer-events-none">
                                <span class="text-red-600 text-lg">📍</span>
                                <span class="bg-white/90 text-neutral-900 text-[8px] font-black px-1 rounded shadow-xs block">Kopi CaraKita</span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [2.5: HOMEPAGE STAFF (AKTIF)] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="homepage staff aktif hijau masuk 9/24 hari barista">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">HOMEPAGE STAF...</span>
                        <a href="{{ route('staff.dashboard') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <!-- Header: Logo + Bell -->
                            <div class="flex items-center justify-between pb-2">
                                <span class="font-hand text-xl font-bold text-[#F99C19]">Carakita</span>
                                <span class="text-amber-500 text-sm">🔔</span>
                            </div>

                            <!-- Barista Card (Aktif Hijau) -->
                            <div class="w-full rounded-2xl p-3 bg-gradient-to-b from-neutral-900 via-neutral-800 to-neutral-900 text-white shadow-xs flex flex-col items-center text-center relative overflow-hidden">
                                <div class="w-12 h-12 rounded-full border border-white/80 overflow-hidden mb-1.5 bg-neutral-700">
                                    <img src="{{ asset('images/avatar-diva.png') }}" alt="Diva" class="w-full h-full object-cover">
                                </div>
                                <h3 class="text-xs font-black text-white">Hello, DIVA CAHYA!</h3>
                                <p class="text-[10px] text-neutral-300">Full Time BAR</p>
                                <span class="mt-2 inline-block px-3 py-0.5 rounded-full text-[9px] font-bold bg-[#22C55E] text-white">
                                    Aktif
                                </span>
                            </div>

                            <!-- Date & Time -->
                            <div class="text-center py-1">
                                <span class="text-[9px] text-neutral-400">Senin, 11 November 2026 | 00:00:35 WIB</span>
                            </div>

                            <!-- Progress Card (9/24) -->
                            <div class="w-full rounded-xl border border-neutral-200 p-2.5 bg-white">
                                <div class="flex items-center justify-between text-[11px] font-bold text-neutral-800 mb-1.5">
                                    <span>KAMU SUDAH MASUK</span>
                                    <span class="text-[#F99C19]">9/24 hari</span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-neutral-900 overflow-hidden p-0.5">
                                    <div class="h-full rounded-full bg-[#F99C19]" style="width: 37.5%;"></div>
                                </div>
                                <div class="mt-2 flex justify-center">
                                    <span class="px-3 py-0.5 rounded-full text-[9px] font-bold bg-[#EF4444] text-white">
                                        BELUM MENCUKUPI
                                    </span>
                                </div>
                            </div>

                            <!-- Menu -->
                            <div class="w-full pt-2">
                                <span class="text-[10px] font-black text-neutral-800 uppercase block mb-1.5">Menu</span>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="p-2 rounded-xl bg-pink-50 border border-pink-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-purple-600 mb-0.5">😊</span>
                                        <span class="text-[9px] font-bold text-neutral-800">Presensi</span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-blue-50 border border-blue-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-blue-600 mb-0.5">📝</span>
                                        <span class="text-[9px] font-bold text-neutral-800">Catatan</span>
                                    </div>
                                    <div class="p-2 rounded-xl bg-amber-50 border border-amber-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-orange-500 mb-0.5">📅</span>
                                        <span class="text-[9px] font-bold text-neutral-800">Jadwal</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-4 text-[9px]">
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>☑️</span>History</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>👤</span>Profil</span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [2.6: NOTES COMING SOON] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="notes catatan coming soon">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">NOTES COMING ...</span>
                        <a href="{{ route('staff.notes') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-5 pt-2 pb-4 select-none relative">
                            <div class="text-left">
                                <span class="text-[10px] font-semibold text-neutral-600">‹ Kembali</span>
                            </div>

                            <div class="flex-1 flex flex-col items-center justify-center text-center my-auto">
                                <h3 class="text-xs font-black text-neutral-900 uppercase">Catatan</h3>
                                <p class="text-[11px] font-black text-neutral-800 mt-0.5">COMING SOOOON : ) : )</p>
                            </div>

                            <div class="h-4"></div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>

            <!-- ROW 2: 2 Mockup Screens (History Attendance & Profil Staff) matching user Figma screenshot -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 justify-items-center pt-4">

                <!-- [2.7: HISTORY ATTENDANCE] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="history attendance kalender november 2026 tanggal masuk 9/24 hari">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">HISTORY ATTEND...</span>
                        <a href="{{ route('staff.history') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <!-- Toggle -->
                            <div class="flex justify-center pb-2">
                                <div class="inline-flex p-0.5 bg-neutral-100 rounded-full text-[9px]">
                                    <span class="px-3 py-0.5 rounded-full font-bold bg-[#F99C19] text-white">History</span>
                                    <span class="px-3 py-0.5 rounded-full font-bold text-neutral-500">Profil</span>
                                </div>
                            </div>

                            <!-- Calendar -->
                            <div class="rounded-xl border border-neutral-200 p-2.5 bg-white text-center">
                                <div class="flex justify-between items-center text-[10px] font-black mb-1">
                                    <span>November 2026</span>
                                    <span class="text-neutral-400">‹ ›</span>
                                </div>
                                <div class="grid grid-cols-7 text-[8px] font-bold text-neutral-400 mb-1">
                                    <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                                </div>
                                <div class="grid grid-cols-7 text-[9px] gap-y-1 text-neutral-700">
                                    <span class="text-neutral-300">1</span>
                                    <span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span>
                                    <span>8</span>
                                    <!-- Circled 9 -->
                                    <span class="flex items-center justify-center">
                                        <span class="w-4 h-4 rounded-full border border-[#F99C19] text-[#F99C19] font-black flex items-center justify-center text-[8px]">9</span>
                                    </span>
                                    <span>10</span><span>11</span><span>12</span><span>13</span><span>14</span>
                                    <span>15</span><span>16</span><span>17</span><span>18</span><span>19</span><span>20</span><span>21</span>
                                    <span>22</span><span>23</span><span>24</span><span>25</span><span>26</span><span>27</span><span>28</span>
                                    <span>29</span><span>30</span>
                                </div>
                            </div>

                            <!-- Statistics -->
                            <div class="rounded-xl border border-neutral-200 p-2.5 bg-white my-1">
                                <p class="text-[9px] font-bold text-neutral-700 leading-tight">
                                    Kamu Pada Bulan NOVEMBER 2026<br>Sudah Masuk
                                </p>
                                <div class="text-xs font-black text-neutral-900 my-1">9/24 hari</div>
                                <div class="w-full h-2 rounded-full bg-neutral-900 overflow-hidden p-0.5">
                                    <div class="h-full rounded-full bg-[#F99C19]" style="width: 37.5%;"></div>
                                </div>
                                <div class="mt-1.5 flex justify-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[8px] font-bold bg-[#EF4444] text-white">
                                        BELUM MENCUKUPI
                                    </span>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-4 text-[9px]">
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>☑️</span>History</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>👤</span>Profil</span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [2.8: PROFIL STAFF] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="profil staff diva cahya email password tahun bergabung owner logout">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">PROFIL STAFF</span>
                        <a href="{{ route('staff.profile-page') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <!-- Toggle -->
                            <div class="flex justify-center pb-2">
                                <div class="inline-flex p-0.5 bg-neutral-100 rounded-full text-[9px]">
                                    <span class="px-3 py-0.5 rounded-full font-bold text-neutral-500">History</span>
                                    <span class="px-3 py-0.5 rounded-full font-bold bg-[#F99C19] text-white">Profil</span>
                                </div>
                            </div>

                            <!-- Barista Avatar & Name -->
                            <div class="flex items-center space-x-2.5 pb-2 border-b border-neutral-100">
                                <div class="w-10 h-10 rounded-full border border-neutral-200 overflow-hidden shrink-0">
                                    <img src="{{ asset('images/avatar-diva.png') }}" alt="Diva" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-neutral-900 uppercase">DIVA CAHYA</h4>
                                    <span class="text-[9px] font-bold text-[#F99C19]">edit foto →</span>
                                </div>
                            </div>

                            <!-- List Information -->
                            <div class="space-y-2 py-1 text-[9px]">
                                <div>
                                    <span class="text-neutral-400 block font-semibold">✉️ Email</span>
                                    <span class="text-neutral-800 font-bold block">divacahya@gmail.com</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-neutral-400 block font-semibold">🔑 Password Email</span>
                                        <span class="text-neutral-800 font-bold block">••••••••</span>
                                    </div>
                                    <span class="text-neutral-400">👁️</span>
                                </div>
                                <div>
                                    <span class="text-neutral-400 block font-semibold">📅 Tahun Bergabung</span>
                                    <span class="text-neutral-800 font-bold block">11 Agustus 2023</span>
                                </div>
                                <div>
                                    <span class="text-neutral-400 block font-semibold">👤 Email Owner</span>
                                    <span class="text-neutral-800 font-bold block">fransiskus_neidyono@gmail.com</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="border-t border-neutral-100 pt-1.5 space-y-1.5 text-[9px] font-bold text-neutral-700">
                                <div class="flex items-center justify-between">
                                    <span>🗑️ Hapus perangkat</span>
                                    <span class="text-neutral-400">›</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>🚪 Keluar</span>
                                    <span class="text-neutral-400">›</span>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-4 text-[9px]">
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>☑️</span>History</span>
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>👤</span>Profil</span>
                            </div>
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
        <!-- ================= FLOW 4: OWNER MANAGEMENT & DASHBOARD (8 SCREENS) ======== -->
        <!-- ========================================================================= -->
        <section id="flow-4" class="flow-section space-y-6">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-purple-500/20 text-purple-400 border border-purple-500/30 font-black text-sm flex items-center justify-center">4</span>
                    <div>
                        <h2 class="text-lg font-black text-white tracking-wide flex items-center gap-2">
                            <span>Flow 4: Pusat Kendali & Manajemen Owner (8 Layar Sesuai Urutan)</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-500/10 text-purple-400">Owner / Superadmin</span>
                        </h2>
                        <p class="text-xs text-neutral-400">Susunan lengkap: 1. Homepage Owner, 2. Laporan Karyawan, 3. Daftar Kehadiran, 4. Notes Coming Soon, 5. Up Schedule, 6. History Absen Harian, 7. Chat Bot Owner, 8. Profil Owner.</p>
                    </div>
                </div>
                <span class="text-xs font-mono text-neutral-500 hidden sm:block">8 Mockup Screens</span>
            </div>

            <!-- ROW 1: Screens 1 to 4 (Homepage Owner, Laporan Karyawan, Daftar Kehadiran, Notes Coming Soon) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4 gap-6 justify-items-center">

                <!-- [4.1: HOMEPAGE OWNER] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="homepage owner fransiskus herdyan ask a question menu laporan catatan jadwal history">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">1. HOMEPAGE OWNER</span>
                        <a href="{{ route('owner.dashboard') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <!-- Header: Logo + Bell -->
                            <div class="flex items-center justify-between pb-2">
                                <span class="font-hand text-xl font-bold text-[#F99C19]">CaraKita</span>
                                <span class="text-amber-500 text-sm">🔔</span>
                            </div>

                            <!-- Owner Card Fransiskus Herdyan -->
                            <div class="w-full rounded-2xl p-3 bg-gradient-to-b from-neutral-900 via-neutral-800 to-neutral-900 text-white shadow-xs flex flex-col items-center text-center relative overflow-hidden">
                                <div class="w-12 h-12 rounded-full border border-white/80 overflow-hidden mb-1.5 bg-neutral-700">
                                    <img src="{{ asset('images/avatar-herdyan.png') }}" alt="Fransiskus" class="w-full h-full object-cover">
                                </div>
                                <h3 class="text-xs font-black text-white uppercase">Hello, FRANSISKUS HERDYAN!</h3>
                                <p class="text-[10px] text-neutral-300 font-bold uppercase mt-0.5">OWNER</p>
                            </div>

                            <!-- Date & Time -->
                            <div class="text-center py-1">
                                <span class="text-[9px] text-neutral-400">Senin, 11 November 2026 | 00:00:25 WIB</span>
                            </div>

                            <!-- Ask a Question Search Bar -->
                            <div class="w-full py-0.5">
                                <div class="w-full py-2 px-3.5 bg-white border border-amber-300 rounded-full shadow-xs flex items-center justify-between text-xs text-neutral-400">
                                    <span class="text-neutral-500 text-[11px] font-medium">Ask a question</span>
                                    <span class="text-neutral-600 text-xs">🔍</span>
                                </div>
                            </div>

                            <!-- Menu Section (4 pastel buttons) -->
                            <div class="w-full pt-2">
                                <span class="text-[10px] font-black text-neutral-800 uppercase block mb-1.5">Menu</span>
                                <div class="grid grid-cols-4 gap-1.5">
                                    <div class="p-1.5 rounded-xl bg-purple-50 border border-purple-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-purple-600 mb-0.5">📊</span>
                                        <span class="text-[8px] font-bold text-neutral-800">Laporan</span>
                                    </div>
                                    <div class="p-1.5 rounded-xl bg-blue-50 border border-blue-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-blue-600 mb-0.5">📝</span>
                                        <span class="text-[8px] font-bold text-neutral-800">Catatan</span>
                                    </div>
                                    <div class="p-1.5 rounded-xl bg-amber-50 border border-amber-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-orange-500 mb-0.5">📅</span>
                                        <span class="text-[8px] font-bold text-neutral-800">Jadwal</span>
                                    </div>
                                    <div class="p-1.5 rounded-xl bg-rose-50 border border-rose-100 flex flex-col items-center text-center">
                                        <span class="text-xs text-rose-500 mb-0.5">☑️</span>
                                        <span class="text-[8px] font-bold text-neutral-800">History</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-6 text-[9px]">
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>💬</span>Chat Bot</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>👤</span>Profil</span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [4.2: LAPORAN KARYAWAN] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="laporan karyawan kitchen bar part-time full-time 12 karyawan bimbi angga oca lala renja diva sarah awa zul zaim syahla gigih">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">2. LAPORAN KARYAWAN</span>
                        <a href="{{ route('owner.report') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <div>
                                <span class="text-[10px] font-semibold text-neutral-600 block pb-1">‹ Kembali</span>
                                <h3 class="text-xs font-black text-neutral-900">Laporan Karyawan</h3>
                                <p class="text-[9px] text-neutral-400 font-medium">Daftar tim kitchen dan bar</p>
                                <div class="w-6 h-0.5 bg-[#F99C19] mt-0.5 mb-2 rounded-full"></div>

                                <!-- Stats Peach Box -->
                                <div class="rounded-xl bg-[#FFF6E9] border border-amber-200 p-2 flex justify-around text-center text-neutral-900 mb-2">
                                    <div><span class="text-xs font-black block">12</span><span class="text-[8px] text-neutral-400">Total karyawan</span></div>
                                    <div class="w-px bg-amber-200"></div>
                                    <div><span class="text-xs font-black block">8</span><span class="text-[8px] text-neutral-400">Part-time</span></div>
                                    <div class="w-px bg-amber-200"></div>
                                    <div><span class="text-xs font-black block">4</span><span class="text-[8px] text-neutral-400">Full-time</span></div>
                                </div>

                                <!-- Categories -->
                                <div class="space-y-1.5 text-[9px]">
                                    <div class="p-1.5 rounded-lg border border-neutral-100 bg-white">
                                        <div class="flex justify-between font-bold text-neutral-900 mb-0.5">
                                            <span>Kitchen - Part-time</span>
                                            <span class="text-[#F99C19]">4</span>
                                        </div>
                                        <div class="grid grid-cols-2 text-neutral-600">
                                            <span>• bimbi</span><span>• angga</span>
                                            <span>• oca</span><span>• lala</span>
                                        </div>
                                    </div>
                                    <div class="p-1.5 rounded-lg border border-neutral-100 bg-white">
                                        <div class="flex justify-between font-bold text-neutral-900 mb-0.5">
                                            <span>Kitchen - Full-time</span>
                                            <span class="text-[#F99C19]">2</span>
                                        </div>
                                        <div class="grid grid-cols-2 text-neutral-600">
                                            <span>• renja</span><span>• diva</span>
                                        </div>
                                    </div>
                                    <div class="p-1.5 rounded-lg border border-neutral-100 bg-white">
                                        <div class="flex justify-between font-bold text-neutral-900 mb-0.5">
                                            <span>Bar - Part-time</span>
                                            <span class="text-[#F99C19]">4</span>
                                        </div>
                                        <div class="grid grid-cols-2 text-neutral-600">
                                            <span>• sarah</span><span>• awa</span>
                                            <span>• zul</span><span>• zaim</span>
                                        </div>
                                    </div>
                                    <div class="p-1.5 rounded-lg border border-neutral-100 bg-white">
                                        <div class="flex justify-between font-bold text-neutral-900 mb-0.5">
                                            <span>Bar - Full-time</span>
                                            <span class="text-[#F99C19]">2</span>
                                        </div>
                                        <div class="grid grid-cols-2 text-neutral-600">
                                            <span>• syahla</span><span>• gigih</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <span class="text-[8px] text-neutral-400 text-center block pt-1">Kitchen: 6 karyawan • Bar: 6 karyawan</span>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [4.3: DAFTAR KEHADIRAN KARYAWAN] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="daftar kehadiran karyawan november 2026 andi budi citra dimas masuk tidak masuk">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">3. DAFTAR KEHADIRAN...</span>
                        <a href="{{ route('owner.attendance-list') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <div>
                                <span class="text-[10px] font-semibold text-neutral-600 block pb-1">‹ Kembali</span>
                                <h3 class="text-xs font-black text-neutral-900">Kehadiran karyawan</h3>
                                <p class="text-[9px] text-neutral-400 font-medium">Kitchen - Part-time</p>
                                <div class="w-6 h-0.5 bg-[#F99C19] mt-0.5 mb-2 rounded-full"></div>

                                <!-- November 2026 Pill -->
                                <div class="flex justify-center my-2">
                                    <span class="px-3 py-1 rounded-lg bg-[#FFF6E9] border border-amber-200 text-[9px] font-bold text-neutral-800">
                                        November ▾ 2026 ▾
                                    </span>
                                </div>

                                <!-- Attendance Table List -->
                                <div class="rounded-xl border border-neutral-200 overflow-hidden text-[9px]">
                                    <div class="grid grid-cols-12 px-2 py-1.5 bg-neutral-50 font-bold text-neutral-400 uppercase">
                                        <span class="col-span-6">Nama karyawan</span>
                                        <span class="col-span-3 text-center">Masuk</span>
                                        <span class="col-span-3 text-center">Tidak masuk</span>
                                    </div>
                                    <div class="divide-y divide-neutral-100 font-semibold">
                                        <div class="grid grid-cols-12 px-2 py-2 items-center">
                                            <span class="col-span-6 font-bold text-neutral-800">Andi Pratama</span>
                                            <span class="col-span-3 text-center text-emerald-600 font-bold">16 kali</span>
                                            <span class="col-span-3 text-center text-red-500 font-bold">4 kali</span>
                                        </div>
                                        <div class="grid grid-cols-12 px-2 py-2 items-center">
                                            <span class="col-span-6 font-bold text-neutral-800">Budi Santoso</span>
                                            <span class="col-span-3 text-center text-emerald-600 font-bold">18 kali</span>
                                            <span class="col-span-3 text-center text-red-500 font-bold">2 kali</span>
                                        </div>
                                        <div class="grid grid-cols-12 px-2 py-2 items-center">
                                            <span class="col-span-6 font-bold text-neutral-800">Citra Lestari</span>
                                            <span class="col-span-3 text-center text-emerald-600 font-bold">19 kali</span>
                                            <span class="col-span-3 text-center text-red-500 font-bold">1 kali</span>
                                        </div>
                                        <div class="grid grid-cols-12 px-2 py-2 items-center">
                                            <span class="col-span-6 font-bold text-neutral-800">Dimas Saputra</span>
                                            <span class="col-span-3 text-center text-emerald-600 font-bold">17 kali</span>
                                            <span class="col-span-3 text-center text-red-500 font-bold">3 kali</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="h-2"></div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [4.4: NOTES COMING SOON] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="notes catatan coming soon owner">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">4. NOTES COMING SOON</span>
                        <a href="{{ route('owner.notes') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-5 pt-2 pb-4 select-none relative">
                            <div class="text-left">
                                <span class="text-[10px] font-semibold text-neutral-600">‹ Kembali</span>
                            </div>

                            <div class="flex-1 flex flex-col items-center justify-center text-center my-auto">
                                <h3 class="text-xs font-black text-neutral-900 uppercase">Catatan</h3>
                                <p class="text-[11px] font-black text-neutral-800 mt-0.5">COMING SOOOON : ) : )</p>
                            </div>

                            <div class="h-4"></div>
                        </div>
                    </x-mobile-frame>
                </div>

            </div>

            <!-- ROW 2: Screens 5 to 8 (Up Schedule, History Absen Harian, Chat Bot Owner, Profil Owner) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4 gap-6 justify-items-center pt-2">

                <!-- [4.5: UP SCHEDULE] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="up schedule upload jadwal pdf owner">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">5. UP SCHEDULE</span>
                        <a href="{{ route('owner.schedule') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-4 select-none relative">
                            <div>
                                <span class="text-[10px] font-semibold text-neutral-600 block pb-2">‹ Kembali</span>
                                <h3 class="text-xs font-black text-neutral-900 uppercase text-center mt-2 mb-4">JADWAL</h3>

                                <div class="w-full pt-1">
                                    <div class="w-full py-2.5 bg-[#F99C19] text-white text-[11px] font-bold rounded-xl shadow-md text-center">
                                        Upload Jadwal PDF
                                    </div>
                                </div>
                            </div>

                            <div class="h-4"></div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [4.6: HISTORY ABSEN HARIAN OWNER] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="history absen harian owner 12 absensi sukses 14 desember 2022 bimbi anggi oca lala renja diva sarah awa zul zaim gigih syahla">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">6. HISTORY ABSEN HARIAN</span>
                        <a href="{{ route('owner.attendance-history') }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-3.5 pt-2 pb-3 select-none relative">
                            <div>
                                <span class="text-[9px] font-semibold text-neutral-600 block pb-1">‹ Kembali</span>
                                <h3 class="text-xs font-black text-neutral-900">Riwayat absensi</h3>
                                <p class="text-[8px] text-neutral-400">Daftar absensi harian yang berhasil</p>
                                <div class="w-6 h-0.5 bg-[#F99C19] mt-0.5 mb-1.5 rounded-full"></div>

                                <!-- Summary Peach Card -->
                                <div class="rounded-xl bg-[#FFF6E9] border border-amber-200 p-2 flex items-center space-x-2.5 mb-2">
                                    <span class="text-base font-black text-neutral-900">12</span>
                                    <div>
                                        <span class="text-[9px] font-bold text-neutral-900 block leading-tight">Absensi sukses</span>
                                        <span class="text-[7px] text-neutral-400">Semua absensi tercatat beresolusi</span>
                                    </div>
                                </div>

                                <div class="flex justify-between text-[9px] font-bold text-neutral-700 pb-1">
                                    <span>14 Desember 2022</span>
                                    <span class="text-neutral-400 text-[8px]">12 karyawan</span>
                                </div>

                                <!-- Compact list of attendances -->
                                <div class="space-y-1 text-[8px]">
                                    <div class="p-1 rounded bg-neutral-50 flex items-center justify-between">
                                        <span class="font-bold">B Bimbi (Kitchen Part-time)</span>
                                        <span class="text-emerald-600 font-bold">Sukses 15.56</span>
                                    </div>
                                    <div class="p-1 rounded bg-neutral-50 flex items-center justify-between">
                                        <span class="font-bold">A Anggi (Kitchen Part-time)</span>
                                        <span class="text-emerald-600 font-bold">Sukses 15.56</span>
                                    </div>
                                    <div class="p-1 rounded bg-neutral-50 flex items-center justify-between">
                                        <span class="font-bold">O Oca (Kitchen Part-time)</span>
                                        <span class="text-emerald-600 font-bold">Sukses 15.56</span>
                                    </div>
                                    <div class="p-1 rounded bg-neutral-50 flex items-center justify-between">
                                        <span class="font-bold">L Lala (Kitchen Part-time)</span>
                                        <span class="text-emerald-600 font-bold">Sukses 15.56</span>
                                    </div>
                                    <div class="p-1 rounded bg-neutral-50 flex items-center justify-between">
                                        <span class="font-bold">R Renja (Kitchen Full-time)</span>
                                        <span class="text-emerald-600 font-bold">Sukses 15.56</span>
                                    </div>
                                    <div class="p-1 rounded bg-neutral-50 flex items-center justify-between">
                                        <span class="font-bold">D Diva (Kitchen Full-time)</span>
                                        <span class="text-emerald-600 font-bold">Sukses 15.56</span>
                                    </div>
                                </div>
                            </div>

                            <span class="text-[7px] text-neutral-400 text-center block pt-1">+ 6 Karyawan lainnya (Sukses)</span>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [4.7: CHAT BOT OWNER] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="chat bot owner ck ai what would you like to ask today syahla gambar pdf">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">7. CHAT BOT OWNER</span>
                        <a href="{{ route('owner.dashboard', ['tab' => 'chatbot']) }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <div class="text-left pb-2">
                                <span class="text-[10px] font-black text-neutral-800">CK AI</span>
                            </div>

                            <div class="flex-1 flex flex-col items-center justify-center text-center my-auto px-2">
                                <h4 class="text-sm font-bold text-neutral-900 leading-snug">
                                    What would you like<br>to ask today?
                                </h4>
                            </div>

                            <!-- Chat Prompt Box -->
                            <div class="w-full bg-neutral-50 border border-neutral-200 rounded-xl p-2.5 mb-2 shadow-2xs">
                                <p class="text-[9px] font-medium text-neutral-700 leading-tight mb-2">
                                    Buatkan saya rekapan daftar masuk absen nama syahla
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex gap-1 text-[8px] font-bold text-neutral-600">
                                        <span class="px-2 py-0.5 bg-white border border-neutral-200 rounded-full">Gambar</span>
                                        <span class="px-2 py-0.5 bg-white border border-neutral-200 rounded-full">PDF</span>
                                    </div>
                                    <div class="w-6 h-6 rounded-full bg-[#F99C19] text-white flex items-center justify-center text-xs">
                                        ↑
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-6 text-[9px]">
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>💬</span>Chat Bot</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>👤</span>Profil</span>
                            </div>
                        </div>
                    </x-mobile-frame>
                </div>

                <!-- [4.8: PROFIL OWNER] -->
                <div class="mockup-card flex flex-col items-center w-full" data-keywords="profil owner fransiskus herdyan email password tahun bergabung hapus perangkat keluar">
                    <div class="flex items-center justify-between w-full max-w-[375px] mb-2 px-2 text-xs">
                        <span class="font-extrabold text-neutral-300 tracking-wider uppercase text-[11px]">8. PROFIL OWNER</span>
                        <a href="{{ route('owner.dashboard', ['tab' => 'profile']) }}" target="_blank" class="text-[10px] text-amber-400 hover:underline font-bold bg-amber-400/10 px-2 py-0.5 rounded">Live ↗</a>
                    </div>
                    <x-mobile-frame statusBarColor="text-neutral-900" batteryColor="border-neutral-900" homeBarColor="bg-neutral-900" statusTime="00:00">
                        <div class="w-full h-full bg-white flex flex-col justify-between px-4 pt-2 pb-3 select-none relative">
                            <!-- Owner Top Pill -->
                            <div class="flex justify-center pb-2">
                                <span class="px-4 py-0.5 rounded-full text-[9px] font-bold bg-[#F99C19] text-white shadow-2xs">
                                    Owner
                                </span>
                            </div>

                            <!-- Profile Header -->
                            <div class="flex items-center space-x-2.5 pb-2 border-b border-neutral-100">
                                <div class="w-10 h-10 rounded-full border border-neutral-200 overflow-hidden shrink-0">
                                    <img src="{{ asset('images/avatar-herdyan.png') }}" alt="Fransiskus" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-neutral-900 uppercase">FRANSISKUS HERDYAN</h4>
                                    <span class="text-[9px] font-bold text-[#F99C19]">edit foto →</span>
                                </div>
                            </div>

                            <!-- Info List -->
                            <div class="space-y-2 py-1 text-[9px]">
                                <div>
                                    <span class="text-neutral-400 block font-semibold">✉️ Email</span>
                                    <span class="text-neutral-800 font-bold block">fransiskus_herdyan@gmail.com</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-neutral-400 block font-semibold">🔑 Password Email</span>
                                        <span class="text-neutral-800 font-bold block">••••••••</span>
                                    </div>
                                    <span class="text-neutral-400">👁️</span>
                                </div>
                                <div>
                                    <span class="text-neutral-400 block font-semibold">📅 Tahun Bergabung</span>
                                    <span class="text-neutral-800 font-bold block">1 Januari 2021</span>
                                </div>
                                <div>
                                    <span class="text-neutral-400 block font-semibold">👤 Email Owner</span>
                                    <span class="text-neutral-800 font-bold block">fransiskus_herdyan@gmail.com</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="border-t border-neutral-100 pt-1.5 space-y-1.5 text-[9px] font-bold text-neutral-700">
                                <div class="flex items-center justify-between">
                                    <span>🗑️ Hapus perangkat</span>
                                    <span class="text-neutral-400">›</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>🚪 Keluar</span>
                                    <span class="text-neutral-400">›</span>
                                </div>
                            </div>

                            <!-- Bottom Nav Bar -->
                            <div class="border-t border-neutral-100 pt-2 flex items-center justify-between px-6 text-[9px]">
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>🏠</span>Home</span>
                                <span class="text-neutral-400 font-bold flex flex-col items-center"><span>💬</span>Chat Bot</span>
                                <span class="text-[#F99C19] font-bold flex flex-col items-center"><span>👤</span>Profil</span>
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