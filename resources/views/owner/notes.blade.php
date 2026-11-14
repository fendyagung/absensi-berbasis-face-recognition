@extends('layouts.app', [
    'title' => 'Catatan Owner - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-white flex flex-col justify-between relative select-none">
    
    <!-- Top Bar: Status Bar + Back Navigation -->
    <div class="w-full flex flex-col shrink-0">
        <!-- Status Bar (00:00) -->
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

        <!-- < Kembali Back Button matching Figma -->
        <div class="px-5 pt-3">
            <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-neutral-700 hover:text-neutral-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Centered Empty State Text matching Figma Mockup -->
    <div class="flex-1 flex flex-col items-center justify-center text-center px-6 my-auto">
        <h2 class="text-sm font-black text-neutral-900 tracking-wide uppercase mb-1">
            Catatan
        </h2>
        <p class="text-xs font-black text-neutral-800 tracking-wider">
            COMING SOOOON : ) : )
        </p>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
