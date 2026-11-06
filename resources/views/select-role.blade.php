@extends('layouts.app', [
    'title' => 'Pilih Peran - Coffee Carakita',
    'statusColor' => 'text-neutral-950',
    'homeBarColor' => 'bg-neutral-950/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full flex flex-col justify-between items-center px-6 pt-7 pb-7 relative select-none">
    
    <!-- Top Header: Logo & Greeting matching user mockup -->
    <div class="w-full flex flex-col items-center text-center z-10 pt-1">
        <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-100" />

        <div class="mt-2 text-center text-neutral-950 leading-tight">
            <h2 class="text-xs sm:text-[13px] font-black tracking-wider uppercase">
                WELCOME TO THE
            </h2>
            <h3 class="text-xs sm:text-[13px] font-black tracking-wider uppercase">
                ONLINE ATTENDANCE SYSTEM
            </h3>
            <h4 class="text-xs sm:text-[13px] font-black tracking-wider uppercase">
                COFFEE CARAKITA
            </h4>
        </div>
    </div>

    <!-- Middle: "Login as?" & Barista Illustration -->
    <div class="w-full flex flex-col items-center my-auto z-10 py-3">
        <span class="text-xs sm:text-sm font-bold text-neutral-950 mb-2">
            Login as?
        </span>

        <x-illustration-barista class="my-1 transform hover:scale-105 transition-transform duration-300" />
    </div>

    <!-- Bottom Buttons: OWNER, FINANCE, STAFF (Pure White Pill Buttons) -->
    <div class="w-full flex flex-col space-y-3 z-10 pt-1 pb-3">
        <!-- OWNER -->
        <a href="{{ route('login', ['role' => 'owner']) }}" 
           class="w-full py-4 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-sm tracking-widest rounded-full shadow-lg text-center transition-all duration-200 transform active:scale-95 flex items-center justify-center">
            OWNER
        </a>

        <!-- FINANCE -->
        <a href="{{ route('login', ['role' => 'finance']) }}" 
           class="w-full py-4 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-sm tracking-widest rounded-full shadow-lg text-center transition-all duration-200 transform active:scale-95 flex items-center justify-center">
            FINANCE
        </a>

        <!-- STAFF -->
        <a href="{{ route('login', ['role' => 'staff']) }}" 
           class="w-full py-4 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-sm tracking-widest rounded-full shadow-lg text-center transition-all duration-200 transform active:scale-95 flex items-center justify-center">
            STAFF
        </a>
    </div>

</div>
@endsection
