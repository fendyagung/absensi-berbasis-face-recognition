@extends('layouts.app', [
    'title' => 'Kehadiran Karyawan - Coffee Carakita',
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
                <a href="{{ route('owner.report') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-neutral-700 hover:text-neutral-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Page Title matching Figma -->
            <div class="mb-3">
                <h1 class="text-base sm:text-lg font-black text-neutral-900">
                    Kehadiran karyawan
                </h1>
                <p class="text-[11px] text-neutral-400 font-medium">
                    Kitchen - Part-time
                </p>
                <div class="w-8 h-0.5 bg-[#F99C19] mt-1.5 rounded-full"></div>
            </div>

            <!-- Month Selector Pill matching Figma -->
            <div class="w-full flex justify-center my-3">
                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-[#FFF6E9] border border-amber-200/80 text-xs font-bold text-neutral-800 shadow-2xs">
                    <span>November</span>
                    <span class="text-neutral-400">▾</span>
                    <span class="ml-1">2026</span>
                    <span class="text-neutral-400">▾</span>
                </div>
            </div>

            <!-- Attendance Table List matching Figma Mockup -->
            <div class="w-full rounded-2xl border border-neutral-200/80 overflow-hidden bg-white shadow-2xs mt-2">
                <!-- Header -->
                <div class="grid grid-cols-12 px-3.5 py-2.5 bg-neutral-50/80 border-b border-neutral-200/80 text-[10px] font-black text-neutral-500 uppercase tracking-wide">
                    <span class="col-span-6">Nama karyawan</span>
                    <span class="col-span-3 text-center">Masuk</span>
                    <span class="col-span-3 text-center">Tidak masuk</span>
                </div>

                <!-- Rows -->
                <div class="divide-y divide-neutral-100 text-xs font-semibold">
                    <!-- Row 1: Andi Pratama -->
                    <div class="grid grid-cols-12 px-3.5 py-3 items-center hover:bg-neutral-50/50 transition">
                        <span class="col-span-6 font-bold text-neutral-900">Andi Pratama</span>
                        <span class="col-span-3 text-center text-emerald-600 font-bold">16 kali</span>
                        <span class="col-span-3 text-center text-red-500 font-bold">4 kali</span>
                    </div>

                    <!-- Row 2: Budi Santoso -->
                    <div class="grid grid-cols-12 px-3.5 py-3 items-center hover:bg-neutral-50/50 transition">
                        <span class="col-span-6 font-bold text-neutral-900">Budi Santoso</span>
                        <span class="col-span-3 text-center text-emerald-600 font-bold">18 kali</span>
                        <span class="col-span-3 text-center text-red-500 font-bold">2 kali</span>
                    </div>

                    <!-- Row 3: Citra Lestari -->
                    <div class="grid grid-cols-12 px-3.5 py-3 items-center hover:bg-neutral-50/50 transition">
                        <span class="col-span-6 font-bold text-neutral-900">Citra Lestari</span>
                        <span class="col-span-3 text-center text-emerald-600 font-bold">19 kali</span>
                        <span class="col-span-3 text-center text-red-500 font-bold">1 kali</span>
                    </div>

                    <!-- Row 4: Dimas Saputra -->
                    <div class="grid grid-cols-12 px-3.5 py-3 items-center hover:bg-neutral-50/50 transition">
                        <span class="col-span-6 font-bold text-neutral-900">Dimas Saputra</span>
                        <span class="col-span-3 text-center text-emerald-600 font-bold">17 kali</span>
                        <span class="col-span-3 text-center text-red-500 font-bold">3 kali</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-2"></div>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
