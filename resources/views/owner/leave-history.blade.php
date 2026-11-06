@extends('layouts.app', [
    'title' => 'Riwayat Lampiran Absensi - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between px-5 pt-4 pb-6 relative select-none">
    
    <!-- Top Header matching Figma -->
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('owner.dashboard') }}" class="w-9 h-9 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-neutral-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>

        <h1 class="text-xs sm:text-sm font-black text-neutral-950 uppercase tracking-wider">
            Riwayat Lampiran Absensi
        </h1>

        <div class="w-9"></div>
    </div>

    <!-- Attendance History Ticket Cards matching Figma Screenshot 4 Frame 1 -->
    <div class="flex-1 w-full space-y-2.5 overflow-y-auto no-scrollbar pb-4">
        @php
            $historyItems = [
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
                ['date' => 'Kamis, 14 Desember 2022 : 15:56', 'type' => 'Absen Keluar', 'status' => 'Pending', 'color' => 'bg-orange-400/30'],
            ];
        @endphp

        @foreach($historyItems as $item)
            <a href="{{ route('owner.leave-detail') }}" 
               class="block w-full p-2.5 bg-orange-400/40 hover:bg-orange-400/60 backdrop-blur-xs border border-white/20 rounded-2xl shadow-sm transition transform active:scale-98">
                <div class="flex items-center space-x-3">
                    <!-- Icon Document / Receipt -->
                    <div class="w-9 h-9 rounded-xl bg-white text-purple-600 flex items-center justify-center shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>

                    <!-- Details -->
                    <div class="flex-1">
                        <span class="text-[10px] sm:text-[11px] font-bold text-neutral-900 block">
                            {{ $item['date'] }}
                        </span>
                        
                        <div class="flex items-center gap-2 mt-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black bg-pink-100 text-pink-700 shadow-2xs">
                                {{ $item['status'] }}
                            </span>
                            <span class="text-[9px] text-neutral-800/60">•</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black bg-cyan-200 text-teal-800 shadow-2xs">
                                {{ $item['type'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Arrow Chevron -->
                    <svg class="w-4 h-4 text-neutral-800/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Bottom Quick Button to Approval Page -->
    <div class="w-full pt-2">
        <a href="{{ route('owner.leave-approvals') }}" 
           class="w-full py-3 bg-white hover:bg-neutral-50 text-neutral-950 font-black text-xs tracking-wider rounded-full shadow-md text-center block transition">
            Lihat Informasi Pengajuan & Approval
        </a>
    </div>

</div>
@endsection