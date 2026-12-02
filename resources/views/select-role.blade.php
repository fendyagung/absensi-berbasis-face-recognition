@extends('layouts.app', [
    'title' => 'Welcome - Carakita Coffee Attendance System',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'welcome-gradient'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] flex flex-col justify-between items-center relative select-none welcome-gradient">
    
    <!-- Status Bar (00:00) -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 shrink-0 text-neutral-900">
        <span class="tracking-tight text-[13px] font-bold">00:00</span>
        
        <div class="flex items-center space-x-1.5">
            <!-- Cellular Signal -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <rect x="2" y="16" width="3" height="4" rx="1"/>
                <rect x="7" y="13" width="3" height="7" rx="1"/>
                <rect x="12" y="9" width="3" height="11" rx="1"/>
                <rect x="17" y="5" width="3" height="15" rx="1"/>
            </svg>
            
            <!-- Wi-Fi -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.5c3.5 0 6.69 1.4 9 3.68L12 19.3 3 11.18c2.31-2.28 5.5-3.68 9-3.68z"/>
            </svg>

            <!-- Battery -->
            <div class="flex items-center space-x-0.5">
                <div class="w-5 h-2.5 rounded-[4px] border-[1.5px] border-neutral-900 p-0.5 flex items-center">
                    <div class="h-full w-full bg-current rounded-[1px]"></div>
                </div>
                <div class="w-0.5 h-1.5 bg-current rounded-r-sm"></div>
            </div>
        </div>
    </div>

    <!-- Top Floating Cups Illustration -->
    <div class="w-full flex justify-center items-center pt-4 sm:pt-6 z-10">
        <img src="{{ asset('images/welcome-cups.png') }}" 
             alt="Carakita Coffee Cups" 
             class="w-40 sm:w-48 object-contain drop-shadow-sm pointer-events-none select-none">
    </div>

    <!-- Middle Header & Callout matching Figma Mockup -->
    <div class="w-full px-6 flex flex-col items-center text-center z-10 my-auto py-2">
        <h1 class="text-sm sm:text-base font-black text-neutral-950 tracking-wider uppercase leading-snug">
            WELCOME TO<br>
            CARAKITA COFFEE<br>
            ATTENDANCE SYSTEM
        </h1>

        <p class="text-xs sm:text-sm font-semibold text-neutral-800 mt-6 mb-2">
            Log in as?
        </p>

        <!-- OWNER & STAFF Rounded Pill Buttons matching Figma Mockup -->
        <div class="w-full max-w-[280px] flex flex-col space-y-3.5 mt-2">
            <!-- OWNER BUTTON -->
            <a href="{{ route('login', ['role' => 'owner']) }}" 
               class="w-full py-3 bg-[#F99C19] hover:bg-[#E28608] active:scale-98 text-white font-black text-xs sm:text-sm tracking-widest rounded-full shadow-md text-center transition-all duration-200">
                OWNER
            </a>

            <!-- STAFF BUTTON -->
            <a href="{{ route('login', ['role' => 'staff']) }}" 
               class="w-full py-3 bg-[#F99C19] hover:bg-[#E28608] active:scale-98 text-white font-black text-xs sm:text-sm tracking-widest rounded-full shadow-md text-center transition-all duration-200">
                STAFF
            </a>

            <!-- WEB VERSION LINK -->
            <a href="{{ route('web.login') }}"
               class="pt-2 text-[11px] font-bold text-neutral-600 hover:text-[#E28608] underline underline-offset-4 transition">
                💻 Buka Versi Web Desktop (Owner & Finance)
            </a>
        </div>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
