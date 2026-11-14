@extends('layouts.app', [
    'title' => 'Laporan Karyawan - Coffee Carakita',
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

    <!-- Main Content -->
    <div class="flex-1 px-5 pt-1 pb-4 flex flex-col justify-between overflow-y-auto no-scrollbar">
        <div>
            <!-- Top Back Navigation -->
            <div class="pb-2">
                <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-neutral-700 hover:text-neutral-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Page Title matching Figma -->
            <div class="mb-3">
                <h1 class="text-base sm:text-lg font-black text-neutral-900">
                    Laporan Karyawan
                </h1>
                <p class="text-[11px] text-neutral-400 font-medium">
                    Daftar tim kitchen dan bar
                </p>
                <div class="w-8 h-0.5 bg-[#F99C19] mt-1.5 rounded-full"></div>
            </div>

            <!-- Stats Summary Card (Peach/Amber Container) matching Figma -->
            <div class="w-full rounded-2xl bg-[#FFF6E9] border border-amber-200/80 p-3.5 flex items-center justify-around text-center mb-4 shadow-2xs">
                <div>
                    <span class="text-lg font-black text-neutral-900 block leading-tight">12</span>
                    <span class="text-[10px] text-neutral-500 font-medium">Total karyawan</span>
                </div>
                <div class="h-8 w-px bg-amber-200/80"></div>
                <div>
                    <span class="text-lg font-black text-neutral-900 block leading-tight">8</span>
                    <span class="text-[10px] text-neutral-500 font-medium">Part-time</span>
                </div>
                <div class="h-8 w-px bg-amber-200/80"></div>
                <div>
                    <span class="text-lg font-black text-neutral-900 block leading-tight">4</span>
                    <span class="text-[10px] text-neutral-500 font-medium">Full-time</span>
                </div>
            </div>

            <!-- Category Accordion / Cards List matching Figma Mockup -->
            <div class="space-y-3">
                <!-- 1. Kitchen - Part-time (Click to view Kehadiran) -->
                <a href="{{ route('owner.attendance-list') }}" class="block w-full rounded-2xl border border-neutral-200/80 hover:border-amber-400 p-3 bg-white shadow-2xs transition group">
                    <div class="flex items-center justify-between mb-2 pb-1 border-b border-neutral-100">
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-black text-neutral-900 group-hover:text-[#F99C19] transition">Kitchen - Part-time</span>
                            <span class="text-[10px] text-amber-500 font-bold group-hover:translate-x-0.5 transition">Lihat Kehadiran →</span>
                        </div>
                        <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold flex items-center justify-center">4</span>
                    </div>
                    <div class="grid grid-cols-2 gap-y-1.5 text-xs text-neutral-700 pl-1 font-medium">
                        <span>• bimbi</span>
                        <span>• angga</span>
                        <span>• oca</span>
                        <span>• lala</span>
                    </div>
                </a>

                <!-- 2. Kitchen - Full-time -->
                <div class="w-full rounded-2xl border border-neutral-200/80 p-3 bg-white shadow-2xs">
                    <div class="flex items-center justify-between mb-2 pb-1 border-b border-neutral-100">
                        <span class="text-xs font-black text-neutral-900">Kitchen - Full-time</span>
                        <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold flex items-center justify-center">2</span>
                    </div>
                    <div class="grid grid-cols-2 gap-y-1.5 text-xs text-neutral-700 pl-1 font-medium">
                        <span>• renja</span>
                        <span>• diva</span>
                    </div>
                </div>

                <!-- 3. Bar - Part-time -->
                <div class="w-full rounded-2xl border border-neutral-200/80 p-3 bg-white shadow-2xs">
                    <div class="flex items-center justify-between mb-2 pb-1 border-b border-neutral-100">
                        <span class="text-xs font-black text-neutral-900">Bar - Part-time</span>
                        <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold flex items-center justify-center">4</span>
                    </div>
                    <div class="grid grid-cols-2 gap-y-1.5 text-xs text-neutral-700 pl-1 font-medium">
                        <span>• sarah</span>
                        <span>• awa</span>
                        <span>• zul</span>
                        <span>• zaim</span>
                    </div>
                </div>

                <!-- 4. Bar - Full-time -->
                <div class="w-full rounded-2xl border border-neutral-200/80 p-3 bg-white shadow-2xs">
                    <div class="flex items-center justify-between mb-2 pb-1 border-b border-neutral-100">
                        <span class="text-xs font-black text-neutral-900">Bar - Full-time</span>
                        <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold flex items-center justify-center">2</span>
                    </div>
                    <div class="grid grid-cols-2 gap-y-1.5 text-xs text-neutral-700 pl-1 font-medium">
                        <span>• syahla</span>
                        <span>• gigih</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="pt-3 text-center">
            <span class="text-[10px] text-neutral-400 font-medium">
                Kitchen: 6 karyawan • Bar: 6 karyawan
            </span>
        </div>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
