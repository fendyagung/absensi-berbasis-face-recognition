@extends('layouts.app', [
    'title' => 'Homepage Staff - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-white flex flex-col justify-between relative select-none">
    
    <!-- Top Status Bar (00:00) -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-30 text-neutral-900 shrink-0">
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


    <!-- ========================================================================= -->
    <!-- TAB 1: HOMEPAGE STAFF (Active by default or when tab=home) -->
    <!-- ========================================================================= -->
    <div id="tab-home" class="tab-pane flex-1 px-5 pt-2 pb-20 flex flex-col justify-between overflow-y-auto no-scrollbar @if(($currentTab ?? 'home') !== 'home') hidden @endif">
        
        <!-- Header Bar: Carakita Logo + Notification Bell -->
        <div class="flex items-center justify-between pb-3">
            <div class="font-hand text-2xl font-bold text-[#F99C19] tracking-wider">
                Carakita
            </div>
            
            <button type="button" class="w-8 h-8 rounded-full flex items-center justify-center text-amber-500 hover:bg-neutral-100 transition relative">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/>
                </svg>
            </button>
        </div>

        <!-- Barista Card with Dark Textured Background matching Figma -->
        <div class="w-full rounded-2xl p-4 bg-gradient-to-b from-neutral-900 via-neutral-800 to-neutral-900 text-white shadow-md flex flex-col items-center justify-center text-center relative overflow-hidden">
            <!-- Subtle Texture/Pattern Overlay -->
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:12px_12px] pointer-events-none"></div>

            <!-- Avatar Photo Diva Cahya -->
            <div class="relative w-16 h-16 rounded-full border-2 border-white/80 overflow-hidden shadow-md mb-2 bg-neutral-700">
                <img src="{{ asset('images/avatar-diva.png') }}" 
                     alt="Diva Cahya" 
                     class="w-full h-full object-cover">
            </div>

            <!-- Name & Role -->
            <h2 class="text-sm font-black text-white tracking-wide">
                Hello, {{ strtoupper($user->name ?? 'DIVA CAHYA') }}!
            </h2>
            <p class="text-[11px] text-neutral-300 font-medium mt-0.5">
                Full Time BAR
            </p>

            <!-- Status Pill Badge (TIDAK AKTIF / Aktif) -->
            @php
                $isCheckedIn = ($todayAttendance && $todayAttendance->check_in_time) || session('demo_checked_in');
                $targetDays = 24;
                $hadirCount = $totalHadir ?? 0;
                if (session('demo_checked_in') && !$todayAttendance && $hadirCount === 0) {
                    $hadirCount = 1;
                }
                $progressPercent = min(100, round(($hadirCount / $targetDays) * 100, 1));
                $isTargetMet = $hadirCount >= $targetDays;
            @endphp
            <div class="mt-2.5">
                @if($isCheckedIn)
                    <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-bold bg-[#22C55E] text-white shadow-sm">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-bold bg-[#EF4444] text-white shadow-sm">
                        TIDAK AKTIF
                    </span>
                @endif
            </div>
        </div>

        <!-- Date & Time Row matching Figma -->
        <div class="text-center py-2.5">
            <span class="text-[10px] font-medium text-neutral-400">
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }} | <span id="liveClockStaff">{{ \Carbon\Carbon::now()->format('H:i:s') }}</span> WIB
            </span>
        </div>

        <!-- Attendance Progress Card matching Figma -->
        <div class="w-full rounded-2xl border border-neutral-200/80 p-3.5 bg-white shadow-xs">
            <div class="flex items-center justify-between text-xs font-bold text-neutral-800 mb-2">
                <span>KAMU SUDAH MASUK</span>
                <span class="text-[#F99C19]">{{ $hadirCount }}/{{ $targetDays }} hari</span>
            </div>

            <!-- Progress Track & Fill -->
            <div class="w-full h-3 rounded-full bg-neutral-900 overflow-hidden p-0.5">
                <div class="h-full rounded-full bg-[#F99C19] transition-all duration-500" 
                     style="width: {{ $progressPercent }}%;"></div>
            </div>

            <!-- Status Pill Badge -->
            <div class="mt-3 flex justify-center">
                @if($isTargetMet)
                    <span class="px-5 py-1 rounded-full text-[10px] font-bold bg-[#22C55E] text-white shadow-xs">
                        MENCUKUPI
                    </span>
                @else
                    <span class="px-5 py-1 rounded-full text-[10px] font-bold bg-[#EF4444] text-white shadow-xs">
                        BELUM MENCUKUPI
                    </span>
                @endif
            </div>
        </div>

        <!-- Menu Action Buttons Section matching Figma -->
        <div class="w-full pt-4">
            <h3 class="text-xs font-black text-neutral-800 uppercase tracking-wide mb-3">
                Menu
            </h3>

            <div class="grid grid-cols-3 gap-3">
                <!-- 1. Presensi (Pink/Purple) -->
                <a href="{{ route('attendance.scan') }}" 
                   class="flex flex-col items-center justify-center p-3 rounded-2xl bg-gradient-to-b from-pink-50 to-purple-50 border border-pink-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-10 h-10 rounded-xl bg-pink-100 flex items-center justify-center text-purple-600 mb-1.5 group-hover:scale-110 transition">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-neutral-800">Presensi</span>
                </a>

                <!-- 2. Catatan (Blue) -->
                <a href="{{ route('staff.notes') }}" 
                   class="flex flex-col items-center justify-center p-3 rounded-2xl bg-gradient-to-b from-blue-50 to-indigo-50 border border-blue-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 mb-1.5 group-hover:scale-110 transition">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-neutral-800">Catatan</span>
                </a>

                <!-- 3. Jadwal (Orange/Peach) -->
                <button type="button" 
                        onclick="switchTab('history')" 
                        class="flex flex-col items-center justify-center p-3 rounded-2xl bg-gradient-to-b from-amber-50 to-orange-50 border border-orange-100 hover:shadow-md transition active:scale-95 group">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-orange-500 mb-1.5 group-hover:scale-110 transition">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-neutral-800">Jadwal</span>
                </button>
            </div>

            @if(session('success'))
                <div class="mt-3 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <!-- Quick Actions: Pengajuan Izin & Unduh Jadwal PDF -->
            <div class="mt-3 grid grid-cols-2 gap-2.5">
                <button type="button" onclick="document.getElementById('modalStaffLeave').classList.remove('hidden')"
                        class="px-3 py-2.5 rounded-xl bg-neutral-900 hover:bg-black text-white text-[11px] font-bold flex items-center justify-center gap-1.5 shadow-xs transition">
                    <span>📝</span>
                    <span>Ajukan Izin</span>
                </button>

                @if(!empty($latestSchedule))
                    <a href="{{ route('schedules.download', $latestSchedule['id']) }}"
                       class="px-3 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 text-[11px] font-bold flex items-center justify-center gap-1.5 transition">
                        <span>📄</span>
                        <span>Jadwal PDF</span>
                    </a>
                @else
                    <button type="button" onclick="switchTab('history')"
                            class="px-3 py-2.5 rounded-xl bg-neutral-100 hover:bg-neutral-200 text-neutral-700 text-[11px] font-bold flex items-center justify-center gap-1.5 transition">
                        <span>📅</span>
                        <span>Kalender</span>
                    </button>
                @endif
            </div>
        </div>

    </div>


    <!-- ========================================================================= -->
    <!-- TAB 2: HISTORY ATTENDANCE (Screen 7 in Figma) -->
    <!-- ========================================================================= -->
    <div id="tab-history" class="tab-pane flex-1 px-5 pt-2 pb-20 flex flex-col justify-between overflow-y-auto no-scrollbar @if(($currentTab ?? 'home') !== 'history') hidden @endif">
        
        <!-- Top Segmented Pill Toggle matching Figma -->
        <div class="flex justify-center pt-1 pb-4">
            <div class="inline-flex p-1 bg-neutral-100 rounded-full">
                <button type="button" class="px-5 py-1 rounded-full text-xs font-bold bg-[#F99C19] text-white shadow-xs">
                    History
                </button>
                <button type="button" onclick="switchTab('profile')" class="px-5 py-1 rounded-full text-xs font-bold text-neutral-500 hover:text-neutral-800 transition">
                    Profil
                </button>
            </div>
        </div>

        @php
            $nowCal = \Carbon\Carbon::now();
            $daysInMonth = $nowCal->daysInMonth;
            $firstDayOfWeek = $nowCal->copy()->startOfMonth()->dayOfWeek;
            $attendedDates = ($attendancesThisMonth ?? collect())->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->day)->toArray();
            if ($isCheckedIn && !in_array($nowCal->day, $attendedDates, true)) {
                $attendedDates[] = $nowCal->day;
            }
        @endphp

        <!-- Calendar Widget matching Figma Mockup -->
        <div class="w-full rounded-2xl border border-neutral-200/80 p-4 bg-white shadow-xs">
            <!-- Month Header with Arrows -->
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black text-neutral-800">{{ $nowCal->locale('id')->isoFormat('MMMM Y') }}</span>
                <div class="flex items-center space-x-1 text-neutral-400">
                    <button type="button" class="p-1 hover:text-neutral-700">‹</button>
                    <button type="button" class="p-1 hover:text-neutral-700">›</button>
                </div>
            </div>

            <!-- Days of Week Header -->
            <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-neutral-400 mb-2">
                <span>Sun</span>
                <span>Mon</span>
                <span>Tue</span>
                <span>Wed</span>
                <span>Thu</span>
                <span>Fri</span>
                <span>Sat</span>
            </div>

            <!-- Calendar Days Grid (Dynamic current month with circled today/attended days) -->
            <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-neutral-700">
                @for($blank = 0; $blank < $firstDayOfWeek; $blank++)
                    <span class="py-1.5 text-neutral-300"></span>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $isToday = ($day === $nowCal->day);
                        $isAttended = in_array($day, $attendedDates, true);
                    @endphp

                    @if($isToday)
                        <span class="py-1.5 flex items-center justify-center">
                            <span class="w-6 h-6 rounded-full border-2 border-[#F99C19] {{ $isAttended ? 'bg-[#F99C19] text-white' : 'text-[#F99C19]' }} font-black flex items-center justify-center text-[11px] shadow-xs">
                                {{ $day }}
                            </span>
                        </span>
                    @elseif($isAttended)
                        <span class="py-1.5 font-bold text-[#F99C19]">{{ $day }}</span>
                    @else
                        <span class="py-1.5">{{ $day }}</span>
                    @endif
                @endfor
            </div>
        </div>

        <!-- Monthly Attendance Statistics Card matching Figma -->
        <div class="w-full rounded-2xl border border-neutral-200/80 p-4 bg-white shadow-xs my-4">
            <p class="text-[11px] font-bold text-neutral-700 leading-tight">
                Kamu Pada Bulan <span class="uppercase">{{ $nowCal->locale('id')->isoFormat('MMMM Y') }}</span><br>
                Sudah Masuk
            </p>

            <div class="mt-2 text-sm font-black text-neutral-900">
                {{ $hadirCount }}/{{ $targetDays }} hari
            </div>

            <!-- Progress Track -->
            <div class="w-full h-3 rounded-full bg-neutral-900 overflow-hidden p-0.5 mt-2">
                <div class="h-full rounded-full bg-[#F99C19]" style="width: {{ $progressPercent }}%;"></div>
            </div>

            <!-- Status Pill Badge -->
            <div class="mt-3.5 flex justify-center">
                @if($isTargetMet)
                    <span class="px-5 py-1 rounded-full text-[10px] font-bold bg-[#22C55E] text-white shadow-xs">
                        MENCUKUPI
                    </span>
                @else
                    <span class="px-5 py-1 rounded-full text-[10px] font-bold bg-[#EF4444] text-white shadow-xs">
                        BELUM MENCUKUPI
                    </span>
                @endif
            </div>
        </div>

        <!-- Riwayat Pengajuan Izin Saya -->
        @if(($myLeaves ?? collect())->isNotEmpty())
            <div class="w-full rounded-2xl border border-neutral-200/80 p-3.5 bg-white shadow-xs space-y-2 mb-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-black text-neutral-800 uppercase">Pengajuan Izin Saya</span>
                    <button type="button" onclick="document.getElementById('modalStaffLeave').classList.remove('hidden')" class="text-[10px] font-bold text-[#F99C19] hover:underline">+ Ajukan</button>
                </div>
                <div class="space-y-1.5">
                    @foreach($myLeaves as $lv)
                        <div class="p-2 rounded-xl bg-neutral-50 border border-neutral-100 flex items-center justify-between gap-2 text-[11px]">
                            <div class="min-w-0">
                                <span class="font-bold text-neutral-900 uppercase">{{ $lv->type }}</span>
                                <span class="text-neutral-400">• {{ \Carbon\Carbon::parse($lv->start_date)->format('d M') }}</span>
                                <p class="text-[10px] text-neutral-500 truncate">{{ $lv->reason }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold shrink-0
                                {{ $lv->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($lv->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ $lv->status === 'approved' ? 'Disetujui' : ($lv->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="h-4"></div>
    </div>


    <!-- ========================================================================= -->
    <!-- TAB 3: PROFIL STAFF (Screen 8 in Figma) -->
    <!-- ========================================================================= -->
    <div id="tab-profile" class="tab-pane flex-1 px-5 pt-2 pb-20 flex flex-col justify-between overflow-y-auto no-scrollbar @if(($currentTab ?? 'home') !== 'profile') hidden @endif">
        
        <!-- Top Segmented Toggle matching Figma -->
        <div class="flex justify-center pt-1 pb-4">
            <div class="inline-flex p-1 bg-neutral-100 rounded-full">
                <button type="button" onclick="switchTab('history')" class="px-5 py-1 rounded-full text-xs font-bold text-neutral-500 hover:text-neutral-800 transition">
                    History
                </button>
                <button type="button" class="px-5 py-1 rounded-full text-xs font-bold bg-[#F99C19] text-white shadow-xs">
                    Profil
                </button>
            </div>
        </div>

        <!-- Staff Avatar & Name Header -->
        <div class="flex items-center space-x-3.5 pb-4 border-b border-neutral-100">
            <div class="w-14 h-14 rounded-full border-2 border-neutral-200 overflow-hidden shadow-xs bg-neutral-100 shrink-0">
                <img src="{{ asset('images/avatar-diva.png') }}" alt="Diva Cahya" class="w-full h-full object-cover">
            </div>
            <div>
                <h2 class="text-sm font-black text-neutral-900 uppercase">
                    {{ $user->name ?? 'DIVA CAHYA' }}
                </h2>
                <a href="#" class="text-[10px] font-bold text-[#F99C19] hover:underline flex items-center gap-1 mt-0.5">
                    <span>edit foto</span>
                    <span>→</span>
                </a>
            </div>
        </div>

        <!-- Information List with Golden/Orange Icons matching Figma -->
        <div class="space-y-4 py-4">
            <!-- 1. Email -->
            <div class="flex items-start space-x-3">
                <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-neutral-400 font-semibold block">Email</span>
                    <span class="text-xs font-bold text-neutral-800">{{ $user->email ?? 'divacahya@gmail.com' }}</span>
                </div>
            </div>

            <!-- 2. Password Email -->
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-3">
                    <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                        <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] text-neutral-400 font-semibold block">Password Email</span>
                        <span class="text-xs font-bold text-neutral-800">••••••••</span>
                    </div>
                </div>
                <button type="button" class="text-neutral-400 hover:text-neutral-600 p-1">
                    👁️
                </button>
            </div>

            <!-- 3. Tahun Bergabung -->
            <div class="flex items-start space-x-3">
                <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-neutral-400 font-semibold block">Tahun Bergabung</span>
                    <span class="text-xs font-bold text-neutral-800">11 Agustus 2023</span>
                </div>
            </div>

            <!-- 4. Email Owner -->
            <div class="flex items-start space-x-3">
                <div class="w-5 h-5 text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-neutral-400 font-semibold block">Email Owner</span>
                    <span class="text-xs font-bold text-neutral-800">fransiskus_herdyan@gmail.com</span>
                </div>
            </div>
        </div>

        <!-- Action Items matching Figma -->
        <div class="border-t border-neutral-100 pt-3 space-y-3">
            <!-- Hapus Perangkat -->
            <a href="#" onclick="alert('Data perangkat telah dibersihkan.'); return false;" class="flex items-center justify-between text-xs font-bold text-neutral-700 hover:text-neutral-900 py-1">
                <span class="flex items-center gap-2.5">
                    <span class="text-neutral-400">🗑️</span>
                    <span>Hapus perangkat</span>
                </span>
                <span class="text-neutral-400">›</span>
            </a>

            <!-- Keluar -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-between text-xs font-bold text-neutral-700 hover:text-red-600 py-1 transition text-left">
                    <span class="flex items-center gap-2.5">
                        <span class="text-neutral-400">🚪</span>
                        <span>Keluar</span>
                    </span>
                    <span class="text-neutral-400">›</span>
                </button>
            </form>
        </div>

        <div class="h-2"></div>
    </div>


    <!-- ========================================================================= -->
    <!-- BOTTOM NAVIGATION BAR (White Bar with Home, History, Profil) -->
    <!-- ========================================================================= -->
    <div class="absolute bottom-0 inset-x-0 bg-white border-t border-neutral-100 px-6 pt-2 pb-5 flex items-center justify-between z-30 shadow-lg">
        <!-- 1. Home -->
        <button type="button" 
                id="nav-home" 
                onclick="switchTab('home')" 
                class="nav-item flex flex-col items-center space-y-0.5 @if(($currentTab ?? 'home') === 'home') text-[#F99C19] @else text-neutral-400 @endif hover:text-[#F99C19] transition">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            <span class="text-[10px] font-bold">Home</span>
        </button>

        <!-- 2. History -->
        <button type="button" 
                id="nav-history" 
                onclick="switchTab('history')" 
                class="nav-item flex flex-col items-center space-y-0.5 @if(($currentTab ?? 'home') === 'history') text-[#F99C19] @else text-neutral-400 @endif hover:text-[#F99C19] transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span class="text-[10px] font-bold">History</span>
        </button>

        <!-- 3. Profil -->
        <button type="button" 
                id="nav-profile" 
                onclick="switchTab('profile')" 
                class="nav-item flex flex-col items-center space-y-0.5 @if(($currentTab ?? 'home') === 'profile') text-[#F99C19] @else text-neutral-400 @endif hover:text-[#F99C19] transition">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <span class="text-[10px] font-bold">Profil</span>
        </button>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="absolute bottom-1 inset-x-0 flex justify-center items-center z-40 pointer-events-none">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

    <!-- Modal Pengajuan Izin / Sakit / Cuti -->
    <div id="modalStaffLeave" class="absolute inset-0 z-50 bg-black/55 backdrop-blur-xs flex items-end sm:items-center justify-center p-3 hidden">
        <div class="bg-white rounded-3xl w-full p-5 shadow-2xl border border-neutral-200 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-black text-neutral-900">Ajukan Izin / Sakit / Cuti</h3>
                <button type="button" onclick="document.getElementById('modalStaffLeave').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700 text-sm">✕</button>
            </div>
            <form action="{{ route('staff.leave') }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Jenis Pengajuan</label>
                    <select name="type" class="w-full px-3 py-2 rounded-xl border border-neutral-300 focus:outline-none focus:ring-1 focus:ring-[#F99C19]">
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="cuti">Cuti</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required class="w-full px-2.5 py-2 rounded-xl border border-neutral-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-bold text-neutral-700 mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ date('Y-m-d') }}" required class="w-full px-2.5 py-2 rounded-xl border border-neutral-300 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Alasan</label>
                    <textarea name="reason" rows="2" required placeholder="Jelaskan alasan izin/sakit..." class="w-full px-3 py-2 rounded-xl border border-neutral-300 text-xs"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Lampiran Foto (Opsional)</label>
                    <input type="file" name="attachment" accept="image/*" class="w-full text-[11px]">
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="document.getElementById('modalStaffLeave').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function switchTab(tabName) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
        
        const targetTab = document.getElementById('tab-' + tabName);
        if (targetTab) {
            targetTab.classList.remove('hidden');
        }

        // Update nav icon active colors
        ['home', 'history', 'profile'].forEach(t => {
            const navBtn = document.getElementById('nav-' + t);
            if (navBtn) {
                if (t === tabName) {
                    navBtn.classList.remove('text-neutral-400');
                    navBtn.classList.add('text-[#F99C19]');
                } else {
                    navBtn.classList.add('text-neutral-400');
                    navBtn.classList.remove('text-[#F99C19]');
                }
            }
        });
    }

    setInterval(() => {
        const el = document.getElementById('liveClockStaff');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        }
    }, 1000);
</script>
@endpush
