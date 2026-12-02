@extends('layouts.app', [
    'title' => 'Lokasi Kedai - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] relative select-none flex flex-col justify-between overflow-hidden bg-white">
    
    <!-- Top Status Bar (00:00) -->
    <div class="absolute top-0 inset-x-0 pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-30 text-neutral-900">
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

    <!-- Floating Top-Left Back Button: < Kembali matching Figma -->
    <div class="absolute top-11 left-5 z-30">
        @php
            $backUrl = (url()->previous() && url()->previous() !== url()->current())
                ? url()->previous()
                : route('staff.dashboard');
        @endphp
        <a href="{{ $backUrl }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#F99C19] hover:bg-[#E28608] active:scale-95 text-white font-bold text-xs rounded-full shadow-md transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Fullscreen Interactive / Crisp Map Graphic matching Figma -->
    <div class="w-full flex-1 relative overflow-hidden flex items-center justify-center pt-8">
        <img src="{{ asset('images/map-carakita.png') }}" 
             alt="Peta Lokasi Kopi Carakita" 
             class="w-full h-full object-cover">

        <!-- Center Location Marker & Label Tooltip -->
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex flex-col items-center pointer-events-none drop-shadow-md">
            <div class="bg-white/95 backdrop-blur px-2.5 py-1 rounded-lg border border-neutral-200 text-center shadow-md mb-1 animate-bounce">
                <span class="text-[11px] font-black text-neutral-900 block leading-tight">Kopi CaraKita</span>
                <span class="text-[9px] text-[#F99C19] font-bold block">Condongcatur, Sleman</span>
            </div>
            <div class="w-7 h-7 text-red-600 flex items-center justify-center">
                <svg class="w-7 h-7 drop-shadow" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-30 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
