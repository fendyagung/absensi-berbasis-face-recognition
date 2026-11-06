@extends('layouts.app', [
    'title' => 'Absen Sukses - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between items-center px-6 pt-7 pb-8 relative select-none">
    
    <!-- Top Brand Logo matching Figma Mockup -->
    <div class="w-full flex justify-center items-center pt-2">
        <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-95" />
    </div>

    <!-- Centered Modal Card matching Figma Frame 12 -->
    <div class="w-full max-w-[320px] bg-white rounded-[32px] shadow-2xl p-6 flex flex-col items-center text-center my-auto relative">
        
        <!-- Illustration: Smartphone with Green Checkmark Shield & Barista Character -->
        <div class="relative w-48 h-36 flex items-center justify-center my-2">
            <!-- Smartphone Vector -->
            <div class="w-20 h-32 rounded-2xl border-[3px] border-neutral-700 bg-neutral-50 flex flex-col items-center pt-2 px-1 shadow-md">
                <div class="w-4 h-1 rounded-full bg-neutral-300 mb-2"></div>
                <!-- Big Green Check Circle -->
                <div class="w-12 h-12 rounded-full bg-emerald-500 shadow-md shadow-emerald-500/30 flex items-center justify-center my-auto text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <!-- Cheerful Barista Figure Next to Phone -->
            <svg class="w-28 h-32 absolute right-0 -bottom-1 drop-shadow-sm" viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Hair -->
                <path d="M 45 28 C 45 15, 65 15, 68 28 C 72 38, 75 42, 75 48 C 72 45, 68 46, 68 46 L 50 46 C 45 46, 42 36, 45 28 Z" fill="#1E293B"/>
                <!-- Face -->
                <ellipse cx="58" cy="32" rx="7" ry="8" fill="#FBCFE8"/>
                <!-- Neck -->
                <rect x="56" y="39" width="4" height="4" fill="#FBCFE8"/>
                <!-- Vest / Suit (Dark Teal / Charcoal) -->
                <path d="M 50 43 L 66 43 L 74 78 L 42 78 Z" fill="#0F766E"/>
                <!-- White inner shirt & tie -->
                <polygon points="56,43 60,52 64,43" fill="#FFFFFF"/>
                <polygon points="59,50 61,50 60,60" fill="#042F2E"/>
                <!-- Arms celebrating -->
                <!-- Right arm raised high in victory -->
                <path d="M 64 45 L 82 25 L 88 28" stroke="#0F766E" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="88" cy="28" r="3.5" fill="#FBCFE8"/>
                <!-- Left arm resting on phone -->
                <path d="M 50 46 L 38 52 L 32 50" stroke="#0F766E" stroke-width="4.5" stroke-linecap="round"/>
                <circle cx="32" cy="50" r="3.5" fill="#FBCFE8"/>
                <!-- Skirt / Pants -->
                <path d="M 46 78 L 70 78 L 74 112 L 64 112 L 58 88 L 52 112 L 42 112 Z" fill="#1E293B"/>
            </svg>
        </div>

        <!-- Success Text -->
        <h2 class="text-base font-black text-neutral-900 tracking-wide mt-3 mb-1">
            Absen Sukses
        </h2>
        
        <p class="text-xs font-semibold text-neutral-600 mb-1">
            {{ session('type') === 'checkin' ? 'Anda masuk pukul' : 'Anda keluar pukul' }}
        </p>

        <!-- Dynamic Time Display -->
        <div class="text-3xl font-black text-neutral-950 tracking-wider my-1">
            {{ \Carbon\Carbon::now()->format('H:i') }}
        </div>

        <p class="text-[11px] font-medium text-neutral-500 mt-1 mb-5">
            Berhasil absen pada tanggal {{ \Carbon\Carbon::now()->isoFormat('DD-MMMM YYYY') }}
        </p>

        <!-- Done Button matching Figma Mockup -->
        <a href="{{ route('staff.dashboard') }}" 
           class="w-full py-3.5 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-sm tracking-wider rounded-full shadow-lg shadow-orange-500/25 text-center transition-all transform active:scale-95">
            Done
        </a>

    </div>

    <!-- Empty Spacer for balanced bottom alignment -->
    <div class="h-4"></div>

</div>
@endsection