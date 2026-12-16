@extends('layouts.app', [
    'title' => 'Homepage Owner - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-white flex flex-col justify-between relative select-none">
    
    <!-- Top Status Bar (00:00) -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-30 text-neutral-900 shrink-0">
        <span class="tracking-tight text-[13px] font-bold">00:00</span>
        
        <div class="flex items-center space-x-1.5">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <rect x="2" y="16" width="3" height="4" rx="1"/>
                <rect x="7" y="13" width="3" height="7" rx="1"/>
                <rect x="12" y="9" width="3" height="11" rx="1"/>
                <rect x="17" y="5" width="3" height="15" rx="1"/>
            </svg>
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.5c3.5 0 6.69 1.4 9 3.68L12 19.3 3 11.18c2.31-2.28 5.5-3.68 9-3.68z"/>
            </svg>
            <div class="flex items-center space-x-0.5">
                <div class="w-5 h-2.5 rounded-[4px] border-[1.5px] border-neutral-900 p-0.5 flex items-center">
                    <div class="h-full w-full bg-current rounded-[1px]"></div>
                </div>
                <div class="w-0.5 h-1.5 bg-current rounded-r-sm"></div>
            </div>
        </div>
    </div>


    <!-- ========================================================================= -->
    <!-- 1. TAB: HOMEPAGE OWNER (Screen 1 in Figma) -->
    <!-- ========================================================================= -->
    <div id="tab-home" class="owner-tab-pane flex-1 px-5 pt-2 pb-20 flex flex-col justify-between overflow-y-auto no-scrollbar @if(($currentTab ?? 'home') !== 'home') hidden @endif">
        
        <!-- Header Bar: Carakita Logo + Bell -->
        <div class="flex items-center justify-between pb-3">
            <div class="font-hand text-2xl font-bold text-[#F99C19] tracking-wider">
                CaraKita
            </div>
            
            <button type="button" class="w-8 h-8 rounded-full flex items-center justify-center text-amber-500 hover:bg-neutral-100 transition relative">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/>
                </svg>
            </button>
        </div>

        <!-- Owner Card with Dark Textured Background matching Figma -->
        <div class="w-full rounded-2xl p-4 bg-gradient-to-b from-neutral-900 via-neutral-800 to-neutral-900 text-white shadow-md flex flex-col items-center justify-center text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:12px_12px] pointer-events-none"></div>

            <!-- Avatar Fransiskus Herdyan -->
            <div class="relative w-16 h-16 rounded-full border-2 border-white/80 overflow-hidden shadow-md mb-2 bg-neutral-700">
                <img src="{{ asset('images/avatar-herdyan.png') }}" 
                     alt="Fransiskus Herdyan" 
                     class="w-full h-full object-cover">
            </div>

            <!-- Name & Role -->
            <h2 class="text-xs sm:text-sm font-black text-white tracking-wide uppercase">
                Hello, {{ strtoupper($user->name ?? 'FRANSISKUS HERDYAN') }}!
            </h2>
            <p class="text-[11px] text-neutral-300 font-bold mt-0.5 tracking-wider uppercase">
                OWNER
            </p>
        </div>

        <!-- Date & Time Row -->
        <div class="text-center py-2.5">
            <span class="text-[10px] font-medium text-neutral-400">
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }} | <span id="liveClockOwner">{{ \Carbon\Carbon::now()->format('H:i:s') }}</span> WIB
            </span>
        </div>

        <!-- AI Assistant Search Bar with Glowing Gradient matching Figma -->
        <div class="w-full py-1">
            <a href="{{ route('owner.dashboard', ['tab' => 'chatbot']) }}" 
               class="w-full py-2.5 px-4 bg-white border-2 border-amber-300/80 rounded-full shadow-[0_0_15px_rgba(249,156,25,0.15)] flex items-center justify-between text-xs text-neutral-400 hover:border-amber-400 transition group">
                <span class="text-neutral-500 font-medium text-xs">Ask a question</span>
                <span class="text-neutral-700 group-hover:scale-110 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
            </a>
        </div>

        <!-- Menu Action Buttons Section matching Figma (4 Pastel Squares) -->
        <div class="w-full pt-4">
            <h3 class="text-xs font-black text-neutral-800 uppercase tracking-wide mb-3">
                Menu
            </h3>

            <div class="grid grid-cols-4 gap-2.5">
                <!-- 1. Laporan (Purple/Pink) -->
                <a href="{{ route('owner.report') }}" 
                   class="flex flex-col items-center justify-center p-2.5 rounded-2xl bg-gradient-to-b from-purple-50 to-pink-50 border border-purple-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center text-purple-600 mb-1 group-hover:scale-110 transition">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-neutral-800">Laporan</span>
                </a>

                <!-- 2. Catatan (Blue) -->
                <a href="{{ route('owner.notes') }}" 
                   class="flex flex-col items-center justify-center p-2.5 rounded-2xl bg-gradient-to-b from-blue-50 to-indigo-50 border border-blue-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 mb-1 group-hover:scale-110 transition">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-neutral-800">Catatan</span>
                </a>

                <!-- 3. Jadwal (Orange/Peach) -->
                <a href="{{ route('owner.schedule') }}" 
                   class="flex flex-col items-center justify-center p-2.5 rounded-2xl bg-gradient-to-b from-amber-50 to-orange-50 border border-orange-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-orange-500 mb-1 group-hover:scale-110 transition">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-neutral-800">Jadwal</span>
                </a>

                <!-- 4. History (Coral/Red) -->
                <a href="{{ route('owner.attendance-history') }}" 
                   class="flex flex-col items-center justify-center p-2.5 rounded-2xl bg-gradient-to-b from-red-50 to-rose-50 border border-red-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-9 h-9 rounded-xl bg-rose-100 flex items-center justify-center text-rose-500 mb-1 group-hover:scale-110 transition">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-neutral-800">History</span>
                </a>
            </div>

            <!-- Quick Management Links for Owner Demo -->
            <div class="grid grid-cols-2 gap-2.5 mt-3">
                <a href="{{ route('owner.employees') }}"
                   class="px-3 py-2 rounded-xl bg-neutral-50 hover:bg-amber-50 border border-neutral-200/80 hover:border-amber-300 flex items-center justify-between text-[11px] font-bold text-neutral-700 transition">
                    <span>👥 Data Karyawan</span>
                    <span class="text-[#F99C19]">→</span>
                </a>
                <a href="{{ route('owner.leave-approvals') }}"
                   class="px-3 py-2 rounded-xl bg-neutral-50 hover:bg-amber-50 border border-neutral-200/80 hover:border-amber-300 flex items-center justify-between text-[11px] font-bold text-neutral-700 transition">
                    <span>📋 Approval Izin</span>
                    <span class="text-[#F99C19]">→</span>
                </a>
            </div>
        </div>

        <div class="h-2"></div>
    </div>


    <!-- ========================================================================= -->
    <!-- 7. TAB: CHAT BOT OWNER (Screen 7 in Figma) -->
    <!-- ========================================================================= -->
    <div id="tab-chatbot" class="owner-tab-pane flex-1 px-5 pt-2 pb-20 flex flex-col justify-between overflow-y-auto no-scrollbar @if(($currentTab ?? 'home') !== 'chatbot') hidden @endif">
        
        <!-- Header -->
        <div class="flex items-center justify-between pb-4">
            <span class="text-xs font-black text-neutral-900 tracking-wider">CK AI</span>
        </div>

        <!-- Center Question Greeting & Chat History matching Figma -->
        <div id="ckAiGreeting" class="flex-1 flex flex-col items-center justify-center text-center my-auto px-4">
            <h1 class="text-xl sm:text-2xl font-bold text-neutral-900 tracking-tight leading-snug">
                What would you like<br>to ask today?
            </h1>
        </div>

        <div id="ckAiMessages" class="hidden flex-1 overflow-y-auto no-scrollbar space-y-3 py-2"></div>

        <!-- Floating Prompt / Action Card matching Figma -->
        <div class="w-full bg-neutral-50 border border-neutral-200/90 rounded-2xl p-3.5 shadow-sm space-y-3">
            <input id="ckAiInput"
                   type="text"
                   value="Buatkan saya rekapan daftar masuk absen nama syahla"
                   placeholder="Tanyakan rekap presensi karyawan..."
                   class="w-full bg-transparent text-xs font-medium text-neutral-700 leading-relaxed focus:outline-none">

            <div class="flex items-center justify-between pt-1">
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="sendCkAiPrompt('Rekap presensi hari ini')" class="px-3 py-1 rounded-full text-[10px] font-bold border border-neutral-300 bg-white text-neutral-700 hover:bg-neutral-50 shadow-2xs">
                        Hari Ini
                    </button>
                    <button type="button" onclick="sendCkAiPrompt('Ekspor laporan PDF/CSV')" class="px-3 py-1 rounded-full text-[10px] font-bold border border-neutral-300 bg-white text-neutral-700 hover:bg-neutral-50 shadow-2xs">
                        PDF
                    </button>
                </div>

                <!-- Submit / Send Arrow Button -->
                <button type="button" 
                        onclick="sendCkAiPrompt()" 
                        class="w-9 h-9 rounded-full bg-[#F99C19] hover:bg-[#E28608] active:scale-95 text-white flex items-center justify-center shadow-md transition">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="h-2"></div>
    </div>


    <!-- ========================================================================= -->
    <!-- 8. TAB: PROFIL OWNER (Screen 8 in Figma) -->
    <!-- ========================================================================= -->
    <div id="tab-profile" class="owner-tab-pane flex-1 px-5 pt-2 pb-20 flex flex-col justify-between overflow-y-auto no-scrollbar @if(($currentTab ?? 'home') !== 'profile') hidden @endif">
        
        <!-- Top Pill Badge: Owner matching Figma -->
        <div class="flex justify-center pt-1 pb-4">
            <span class="px-7 py-1 rounded-full text-xs font-bold bg-[#F99C19] text-white shadow-xs">
                Owner
            </span>
        </div>

        <!-- Owner Profile Header -->
        <div class="flex items-center space-x-3.5 pb-4 border-b border-neutral-100">
            <div class="w-14 h-14 rounded-full border-2 border-neutral-200 overflow-hidden shadow-xs bg-neutral-100 shrink-0">
                <img src="{{ asset('images/avatar-herdyan.png') }}" alt="Fransiskus Herdyan" class="w-full h-full object-cover">
            </div>
            <div>
                <h2 class="text-sm font-black text-neutral-900 uppercase">
                    {{ strtoupper($user->name ?? 'FRANSISKUS HERDYAN') }}
                </h2>
                <button type="button" onclick="document.getElementById('modalEditOwnerProfile').classList.remove('hidden')"
                        class="text-[10px] font-bold text-[#F99C19] hover:underline flex items-center gap-1 mt-0.5">
                    <span>edit profil &amp; foto</span>
                    <span>→</span>
                </button>
            </div>
        </div>

        <!-- Information List with Golden/Orange Icons matching Figma -->
        <div class="space-y-4 py-4">
            <!-- 1. Email -->
            <div class="flex items-start space-x-3">
                <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-neutral-400 font-semibold block">Email</span>
                    <span class="text-xs font-bold text-neutral-800">{{ $user->email ?? 'fransiskus_herdyan@gmail.com' }}</span>
                </div>
            </div>

            <!-- 2. Password Email -->
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-3">
                    <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                        <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] text-neutral-400 font-semibold block">Password Email</span>
                        <span class="text-xs font-bold text-neutral-800">••••••••</span>
                    </div>
                </div>
                <button type="button" class="text-neutral-400 hover:text-neutral-600 p-1">
                    👁️
                </button>
            </div>

            <!-- 3. Tahun Bergabung -->
            <div class="flex items-start space-x-3">
                <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-neutral-400 font-semibold block">Tahun Bergabung</span>
                    <span class="text-xs font-bold text-neutral-800">1 Januari 2021</span>
                </div>
            </div>

            <!-- 4. Email Owner -->
            <div class="flex items-start space-x-3">
                <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-neutral-400 font-semibold block">Email Owner</span>
                    <span class="text-xs font-bold text-neutral-800">{{ $user->email ?? 'fransiskus_herdyan@gmail.com' }}</span>
                </div>
            </div>
        </div>

        <!-- Action Items matching Figma -->
        <div class="border-t border-neutral-100 pt-3 space-y-3">
            <!-- Hapus Perangkat -->
            <a href="#" onclick="alert('Data perangkat telah dibersihkan.'); return false;" class="flex items-center justify-between text-xs font-bold text-neutral-700 hover:text-neutral-900 py-1">
                <span class="flex items-center gap-2.5">
                    <span class="text-neutral-400">🗑️</span>
                    <span>Hapus perangkat</span>
                </span>
                <span class="text-neutral-400">›</span>
            </a>

            <!-- Keluar -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-between text-xs font-bold text-neutral-700 hover:text-red-600 py-1 transition text-left">
                    <span class="flex items-center gap-2.5">
                        <span class="text-neutral-400">🚪</span>
                        <span>Keluar</span>
                    </span>
                    <span class="text-neutral-400">›</span>
                </button>
            </form>
        </div>

        <div class="h-2"></div>
    </div>


    <!-- ========================================================================= -->
    <!-- BOTTOM NAVIGATION BAR (Home, Chat Bot, Profil) -->
    <!-- ========================================================================= -->
    <div class="absolute bottom-0 inset-x-0 bg-white border-t border-neutral-100 px-8 pt-2 pb-5 flex items-center justify-between z-30 shadow-lg">
        <!-- 1. Home -->
        <button type="button" 
                id="owner-nav-home" 
                onclick="switchOwnerTab('home')" 
                class="owner-nav-item flex flex-col items-center space-y-0.5 @if(($currentTab ?? 'home') === 'home') text-[#F99C19] @else text-neutral-400 @endif hover:text-[#F99C19] transition">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            <span class="text-[10px] font-bold">Home</span>
        </button>

        <!-- 2. Chat Bot -->
        <button type="button" 
                id="owner-nav-chatbot" 
                onclick="switchOwnerTab('chatbot')" 
                class="owner-nav-item flex flex-col items-center space-y-0.5 @if(($currentTab ?? 'home') === 'chatbot') text-[#F99C19] @else text-neutral-400 @endif hover:text-[#F99C19] transition">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-3 9H7V9h10v2zm0-4H7V5h10v2zm-4 8H7v-2h6v2z"/>
            </svg>
            <span class="text-[10px] font-bold">Chat Bot</span>
        </button>

        <!-- 3. Profil -->
        <button type="button" 
                id="owner-nav-profile" 
                onclick="switchOwnerTab('profile')" 
                class="owner-nav-item flex flex-col items-center space-y-0.5 @if(($currentTab ?? 'home') === 'profile') text-[#F99C19] @else text-neutral-400 @endif hover:text-[#F99C19] transition">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <span class="text-[10px] font-bold">Profil</span>
        </button>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="absolute bottom-1 inset-x-0 flex justify-center items-center z-40 pointer-events-none">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

    <!-- Modal Edit Profil Owner -->
    <div id="modalEditOwnerProfile" class="absolute inset-0 z-50 bg-black/55 backdrop-blur-xs flex items-end sm:items-center justify-center p-3 hidden">
        <div class="bg-white rounded-3xl w-full p-5 shadow-2xl border border-neutral-200 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-black text-neutral-900">Edit Profil Owner</h3>
                <button type="button" onclick="document.getElementById('modalEditOwnerProfile').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700 text-sm">✕</button>
            </div>
            <form action="{{ route('web.owner.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Nama Owner</label>
                    <input type="text" name="name" value="{{ $user->name ?? 'Fransiskus Herdyan' }}" required class="w-full px-3 py-2 rounded-xl border border-neutral-300 text-xs">
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ $user->email ?? 'fransiskus_herdyan@gmail.com' }}" required class="w-full px-3 py-2 rounded-xl border border-neutral-300 text-xs">
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">No. Telepon</label>
                    <input type="text" name="phone_number" value="{{ $user->phone_number ?? '081234567890' }}" class="w-full px-3 py-2 rounded-xl border border-neutral-300 text-xs">
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="new_password" placeholder="Kosongkan jika tidak ubah" class="w-full px-3 py-2 rounded-xl border border-neutral-300 text-xs">
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="document.getElementById('modalEditOwnerProfile').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function switchOwnerTab(tabName) {
        document.querySelectorAll('.owner-tab-pane').forEach(el => el.classList.add('hidden'));
        
        const targetTab = document.getElementById('tab-' + tabName);
        if (targetTab) {
            targetTab.classList.remove('hidden');
        }

        // Update nav item active states
        ['home', 'chatbot', 'profile'].forEach(t => {
            const navBtn = document.getElementById('owner-nav-' + t);
            if (navBtn) {
                if (t === tabName) {
                    navBtn.classList.remove('text-neutral-400');
                    navBtn.classList.add('text-[#F99C19]');
                } else {
                    navBtn.classList.add('text-neutral-400');
                    navBtn.classList.remove('text-[#F99C19]');
                }
            }
        });
    }

    async function sendCkAiPrompt(preset) {
        const input = document.getElementById('ckAiInput');
        const query = (preset || input.value || '').trim();
        if (!query) return;

        document.getElementById('ckAiGreeting')?.classList.add('hidden');
        const box = document.getElementById('ckAiMessages');
        box.classList.remove('hidden');

        const userMsg = document.createElement('div');
        userMsg.className = 'ml-auto max-w-[85%] rounded-2xl rounded-br-sm bg-[#F99C19] text-white px-3.5 py-2 text-xs font-medium shadow-xs';
        userMsg.textContent = query;
        box.appendChild(userMsg);

        if (!preset) input.value = '';

        const aiMsg = document.createElement('div');
        aiMsg.className = 'mr-auto max-w-[92%] rounded-2xl rounded-bl-sm bg-neutral-100 border border-neutral-200 text-neutral-800 px-3.5 py-2.5 text-xs space-y-1 shadow-2xs';
        aiMsg.innerHTML = '<div class="font-black text-[#F99C19] text-[10px] uppercase">CK AI</div><p class="text-neutral-400 italic">Menganalisis data presensi...</p>';
        box.appendChild(aiMsg);
        box.scrollTop = box.scrollHeight;

        try {
            const res = await fetch('{{ route("owner.chatbot.ask") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ question: query })
            });
            const data = await res.json();
            const badge = data.engine === 'gemini' ? 'CK AI • Gemini' : 'CK AI • Smart Data';
            aiMsg.innerHTML = '';

            const header = document.createElement('div');
            header.className = 'font-black text-[#F99C19] text-[10px] uppercase';
            header.textContent = badge;
            aiMsg.appendChild(header);

            const body = document.createElement('p');
            body.className = 'leading-relaxed whitespace-pre-line';
            body.textContent = data.reply || 'Maaf, tidak ada jawaban.';
            aiMsg.appendChild(body);
        } catch (err) {
            aiMsg.innerHTML = '<div class="font-black text-red-500 text-[10px] uppercase">CK AI</div><p>Gagal terhubung ke server. Silakan coba lagi.</p>';
        }
        box.scrollTop = box.scrollHeight;
    }

    document.getElementById('ckAiInput')?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendCkAiPrompt();
        }
    });

    setInterval(() => {
        const el = document.getElementById('liveClockOwner');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        }
    }, 1000);
</script>
@endpush
