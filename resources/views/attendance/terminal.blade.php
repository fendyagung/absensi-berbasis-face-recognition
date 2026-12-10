@extends('layouts.app', [
    'title' => 'Terminal Absensi Karyawan - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between px-5 pt-4 pb-6 relative select-none">
    
    <!-- Top Role / User Header Card matching Figma -->
    <div class="w-full bg-white/95 rounded-2xl p-3 shadow-sm flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-neutral-200 border border-neutral-300 overflow-hidden flex items-center justify-center font-bold text-neutral-600 text-xs shadow-inner">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-full h-full object-cover">
            </div>
            <div>
                <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black text-amber-700 bg-amber-100 uppercase tracking-wider">
                    Staff
                </span>
                <h2 class="text-xs sm:text-sm font-black text-neutral-900 leading-tight">
                    Diva Cahya
                </h2>
                <span class="text-[10px] text-neutral-400 font-semibold block">
                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM') }}
                </span>
            </div>
        </div>

        <a href="{{ route('staff.dashboard') }}" title="Menu" class="w-8 h-8 rounded-xl bg-neutral-100 hover:bg-neutral-200 flex items-center justify-center text-neutral-600 transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
        </a>
    </div>

    <!-- Map Geolocation Card matching Figma Preview -->
    <div class="w-full mt-3 rounded-2xl overflow-hidden border border-white/60 shadow-md relative bg-[#E5E3DF] h-36">
        <!-- Vector Map Art matching Google Maps style -->
        <svg class="w-full h-full object-cover" viewBox="0 0 340 150" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Background base land -->
            <rect width="340" height="150" fill="#F4F3F0"/>
            <!-- Water / Park green area -->
            <rect x="180" y="20" width="85" height="40" rx="6" fill="#C8E6C9" opacity="0.6"/>
            <text x="188" y="42" font-size="8" fill="#2E7D32" font-weight="bold">Kolam Renang</text>
            <text x="188" y="51" font-size="7" fill="#2E7D32">Aria & Cafe</text>

            <!-- Roads / Streets -->
            <path d="M -10 30 L 350 30" stroke="#FFFFFF" stroke-width="8"/>
            <path d="M -10 30 L 350 30" stroke="#E0E0E0" stroke-width="1.5"/>

            <path d="M -10 90 L 350 90" stroke="#FFFFFF" stroke-width="12"/>
            <path d="M -10 90 L 350 90" stroke="#FFE082" stroke-width="4"/>

            <path d="M 60 -10 L 60 160" stroke="#FFFFFF" stroke-width="8"/>
            <path d="M 120 -10 L 120 160" stroke="#FFFFFF" stroke-width="7"/>
            <path d="M 220 -10 L 220 160" stroke="#FFFFFF" stroke-width="7"/>
            <path d="M 280 -10 L 280 160" stroke="#FFFFFF" stroke-width="8"/>

            <!-- Street Names -->
            <text x="64" y="22" font-size="7" fill="#757575" transform="rotate(90 64,22)">Jl. Nuri</text>
            <text x="124" y="22" font-size="7" fill="#757575" transform="rotate(90 124,22)">Jl. Beo</text>
            <text x="284" y="22" font-size="7" fill="#757575" transform="rotate(90 284,22)">Jl. Anggrek</text>

            <!-- Store Location Marker (Kopi CaraKita) -->
            <g transform="translate(160, 65)">
                <!-- Marker Pin Shadow -->
                <ellipse cx="12" cy="30" rx="8" ry="3" fill="#000000" opacity="0.2"/>
                <!-- Pin Body -->
                <path d="M 12 0 C 5.37 0 0 5.37 0 12 C 0 21 12 30 12 30 C 12 30 24 21 24 12 C 24 5.37 18.63 0 12 0 Z" fill="#E53935"/>
                <circle cx="12" cy="11" r="5" fill="#FFFFFF"/>
                <circle cx="12" cy="11" r="2.5" fill="#E53935"/>
                <!-- Label Pill -->
                <rect x="28" y="4" width="76" height="15" rx="3" fill="#FFFFFF" filter="drop-shadow(0px 1px 2px rgba(0,0,0,0.15))"/>
                <text x="32" y="14" font-size="7.5" font-weight="bold" fill="#212121">Kopi CaraKita</text>
                <text x="32" y="26" font-size="6" fill="#757575">Condongcatur</text>
            </g>
        </svg>

        <!-- Current Geolocation Overlay Badge -->
        <div class="absolute bottom-2 left-2 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full text-[9px] font-bold text-neutral-800 flex items-center gap-1 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Radius Valid (15m dari Bar)</span>
        </div>
    </div>

    <!-- Live Digital Clock & Action Button -->
    <div class="w-full flex flex-col items-center my-3">
        <!-- Big Clock -->
        <div class="text-3xl sm:text-4xl font-black text-neutral-950 tracking-wider">
            {{ \Carbon\Carbon::now()->format('h:i A') }}
        </div>

        <!-- Big Orange KELUAR / MASUK Button matching Figma -->
        <a href="{{ route('attendance.scan') }}" 
           class="w-full max-w-[260px] mt-2 py-3 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-600 active:scale-95 text-white font-black text-xs sm:text-sm tracking-widest uppercase rounded-full shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span>KELUAR</span>
        </a>

        <!-- Location Note below button -->
        <p class="text-[10px] font-semibold text-neutral-900/75 mt-2 flex items-center gap-1">
            <svg class="w-3 h-3 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
            </svg>
            <span>Lokasi anda saat ini: Kantor</span>
        </p>
    </div>

    <!-- Riwayat Absensi Section matching Figma Bottom Cards -->
    <div class="w-full flex-1 flex flex-col min-h-[160px]">
        <h3 class="text-xs font-black text-neutral-900 tracking-wide mb-2">
            Riwayat Absensi
        </h3>

        <div class="space-y-2 overflow-y-auto no-scrollbar flex-1 pb-2">
            <!-- Card 1 -->
            <div class="w-full p-2.5 bg-white/90 rounded-2xl shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-neutral-800 block">
                            Kamis, 14 Desember 2022 : 15:56
                        </span>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-pink-100 text-pink-600">
                                Pending
                            </span>
                            <span class="text-[9px] text-neutral-400">•</span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-teal-100 text-teal-600">
                                Absen Masuk
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="w-full p-2.5 bg-white/90 rounded-2xl shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-neutral-800 block">
                            Kamis, 14 Desember 2022 : 15:56
                        </span>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-pink-100 text-pink-600">
                                Pending
                            </span>
                            <span class="text-[9px] text-neutral-400">•</span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-teal-100 text-teal-600">
                                Absen Keluar
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection