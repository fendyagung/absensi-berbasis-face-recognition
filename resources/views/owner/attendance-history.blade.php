@extends('layouts.app', [
    'title' => 'Riwayat Absensi - Coffee Carakita',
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
                    Riwayat absensi
                </h1>
                <p class="text-[11px] text-neutral-400 font-medium">
                    Daftar absensi harian yang berhasil
                </p>
                <div class="w-8 h-0.5 bg-[#F99C19] mt-1.5 rounded-full"></div>
            </div>

            <!-- Summary Box matching Figma (Peach Card) -->
            <div class="w-full rounded-2xl bg-[#FFF6E9] border border-amber-200/80 p-3.5 flex items-center space-x-3.5 mb-3 shadow-2xs">
                <span class="text-2xl font-black text-neutral-900">12</span>
                <div>
                    <span class="text-xs font-black text-neutral-900 block leading-tight">Absensi sukses</span>
                    <span class="text-[10px] text-neutral-400 font-medium">Semua absensi tercatat beresolusi</span>
                </div>
            </div>

            <!-- Date & Count Subheader matching Figma -->
            <div class="flex items-center justify-between text-[11px] font-bold text-neutral-800 pb-2">
                <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</span>
                <span class="text-[10px] text-neutral-400 font-normal">12 karyawan</span>
            </div>

            <!-- 12 Staff Daily Attendance Items List matching Figma Mockup -->
            <div class="space-y-2">
                @php
                    $attendanceList = [
                        ['initial' => 'B', 'name' => 'Bimbi', 'role' => 'Kitchen Part-time', 'time' => '15.56'],
                        ['initial' => 'A', 'name' => 'Anggi', 'role' => 'Kitchen Part-time', 'time' => '15.56'],
                        ['initial' => 'O', 'name' => 'Oca', 'role' => 'Kitchen Part-time', 'time' => '15.56'],
                        ['initial' => 'L', 'name' => 'Lala', 'role' => 'Kitchen Part-time', 'time' => '15.56'],
                        ['initial' => 'R', 'name' => 'Renja', 'role' => 'Kitchen Full-time', 'time' => '15.56'],
                        ['initial' => 'D', 'name' => 'Diva', 'role' => 'Kitchen Full-time', 'time' => '15.56'],
                        ['initial' => 'S', 'name' => 'Sarah', 'role' => 'Bar Part-time', 'time' => '15.56'],
                        ['initial' => 'A', 'name' => 'Awa', 'role' => 'Bar Part-time', 'time' => '15.56'],
                        ['initial' => 'Z', 'name' => 'Zul', 'role' => 'Bar Part-time', 'time' => '15.56'],
                        ['initial' => 'Z', 'name' => 'Zaim', 'role' => 'Bar Part-time', 'time' => '15.56'],
                        ['initial' => 'G', 'name' => 'Gigih', 'role' => 'Bar Full-time', 'time' => '15.56'],
                        ['initial' => 'S', 'name' => 'Syahla', 'role' => 'Bar Full-time', 'time' => '15.56'],
                    ];
                @endphp

                @foreach($attendanceList as $item)
                    <div class="w-full p-2.5 rounded-xl border border-neutral-100 bg-white hover:bg-neutral-50/60 shadow-2xs flex items-center justify-between transition">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-full bg-amber-50 border border-amber-200 text-[#F99C19] font-black text-xs flex items-center justify-center shrink-0">
                                {{ $item['initial'] }}
                            </div>
                            <div>
                                <span class="text-xs font-bold text-neutral-900 block leading-tight">{{ $item['name'] }}</span>
                                <span class="text-[9px] text-neutral-400 font-medium">{{ $item['role'] }}</span>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200/60">
                                Sukses
                            </span>
                            <span class="block text-[9px] text-neutral-400 font-medium mt-0.5">{{ $item['time'] }}</span>
                        </div>
                    </div>
                @endforeach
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
