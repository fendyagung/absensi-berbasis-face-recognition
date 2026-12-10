@extends('layouts.app', [
    'title' => 'Presensi Sukses - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-white flex flex-col justify-between relative select-none">
    
    <!-- Top Status Bar (00:00) -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 text-neutral-900">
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

    <!-- Main Card Body matching Figma Mockup -->
    <div class="flex-1 px-6 pt-3 pb-2 flex flex-col items-center justify-between">
        
        <!-- Big Orange Heading -->
        <h1 class="text-base sm:text-lg font-black text-[#F99C19] tracking-wider uppercase text-center mt-1">
            SEMANGAT BEKERJA
        </h1>

        <!-- Card Container with Thin Border -->
        <div class="w-full max-w-[320px] rounded-3xl border border-neutral-200/80 p-4 flex flex-col items-center text-center shadow-xs bg-white my-auto">
            
            <p class="text-[10px] text-neutral-400 font-semibold mb-2">
                Berhasil absensi pada tanggal {{ \Carbon\Carbon::now()->locale('id')->isoFormat('DD MMMM YYYY') }}
            </p>

            <!-- Illustration: Smartphone with Green Checkmark & Character -->
            <div class="relative w-44 h-32 flex items-center justify-center my-1">
                <!-- Smartphone Vector -->
                <div class="w-18 h-28 rounded-2xl border-[2.5px] border-neutral-700 bg-neutral-50 flex flex-col items-center pt-2 px-1 shadow-xs">
                    <div class="w-4 h-1 rounded-full bg-neutral-300 mb-2"></div>
                    <!-- Big Green Check Circle -->
                    <div class="w-10 h-10 rounded-full bg-emerald-500 shadow-sm flex items-center justify-center my-auto text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>

                <!-- Cheerful Figure Celebrating Beside Phone -->
                <svg class="w-24 h-28 absolute right-1 -bottom-0.5" viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M 45 28 C 45 15, 65 15, 68 28 C 72 38, 75 42, 75 48 C 72 45, 68 46, 68 46 L 50 46 C 45 46, 42 36, 45 28 Z" fill="#1E293B"/>
                    <ellipse cx="58" cy="32" rx="7" ry="8" fill="#FBCFE8"/>
                    <rect x="56" y="39" width="4" height="4" fill="#FBCFE8"/>
                    <path d="M 50 43 L 66 43 L 74 78 L 42 78 Z" fill="#0F766E"/>
                    <polygon points="56,43 60,52 64,43" fill="#FFFFFF"/>
                    <polygon points="59,50 61,50 60,60" fill="#042F2E"/>
                    <path d="M 64 45 L 82 25 L 88 28" stroke="#0F766E" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="88" cy="28" r="3.5" fill="#FBCFE8"/>
                    <path d="M 50 46 L 38 52 L 32 50" stroke="#0F766E" stroke-width="4.5" stroke-linecap="round"/>
                    <circle cx="32" cy="50" r="3.5" fill="#FBCFE8"/>
                    <path d="M 46 78 L 70 78 L 74 112 L 64 112 L 58 88 L 52 112 L 42 112 Z" fill="#1E293B"/>
                </svg>
            </div>

            <!-- Text Callout -->
            <p class="text-[11px] font-bold text-neutral-800 tracking-wide mt-2">
                attendance successful
            </p>
            <p class="text-[10px] text-neutral-500 font-medium">
                anda masuk pukul
            </p>

            <!-- Digital Clock: 00:00 -->
            <div class="text-3xl font-black text-neutral-950 tracking-wider my-1">
                {{ session('demo_check_in_time') ?? \Carbon\Carbon::now()->format('H:i') }}
            </div>

            <!-- Map Location Card Preview matching Figma -->
            <div class="w-full mt-2.5 pt-2 border-t border-neutral-100 text-left">
                <div class="flex items-center justify-between mb-1 text-[10px]">
                    <span class="font-bold text-neutral-700">Anda Berada Di</span>
                    <a href="{{ route('attendance.location') }}" class="font-semibold text-[#F99C19] hover:underline flex items-center gap-0.5">
                        <span>Check details</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Mini Map Thumbnail with Location Pin -->
                <a href="{{ route('attendance.location') }}" class="block relative w-full h-20 rounded-xl overflow-hidden border border-neutral-200 group">
                    <img src="{{ asset('images/map-carakita.png') }}" alt="Peta Kopi Carakita" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-black/5 flex items-center justify-center">
                        <div class="w-5 h-5 text-red-600 drop-shadow animate-bounce">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Done Rounded Pill Button matching Figma -->
            <div class="w-full pt-3">
                <a href="{{ route('staff.dashboard') }}" 
                   class="block w-full py-2.5 bg-[#F99C19] hover:bg-[#E28608] active:scale-98 text-white font-bold text-xs tracking-wider rounded-full shadow-md text-center transition">
                    Done
                </a>
            </div>

        </div>

    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
