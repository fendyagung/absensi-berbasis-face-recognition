@extends('layouts.app', [
    'title' => 'Informasi Pengajuan Absensi - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between px-5 pt-4 pb-6 relative select-none">
    
    <!-- Top Header matching Figma -->
    <div class="flex items-center justify-between mb-3">
        <a href="{{ route('owner.leave-history') }}" class="w-9 h-9 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-neutral-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>

        <h1 class="text-xs sm:text-sm font-black text-neutral-950 uppercase tracking-wider">
            Informasi Pengajuan Absensi
        </h1>

        <div class="w-9"></div>
    </div>

    <!-- Submissions List Grouped by Date matching Figma Screenshot 4 Frame 2 -->
    <div class="flex-1 w-full space-y-5 overflow-y-auto no-scrollbar pb-4">
        
        <!-- ================= ITEM 1 ================= -->
        <div class="space-y-2 border-b border-neutral-900/15 pb-4">
            <!-- Date Title with Line underline -->
            <div class="border-b border-neutral-900/25 pb-1">
                <h2 class="text-xs sm:text-sm font-black text-neutral-950 tracking-wide">
                    Kamis, 15 Desember 2022
                </h2>
            </div>

            <!-- Email -->
            <p class="text-[11px] font-semibold text-neutral-800">
                Divacahya@gmail.com
            </p>

            <!-- Time Stamp -->
            <div class="flex items-center gap-1.5 text-neutral-900 text-xs font-bold">
                <svg class="w-4 h-4 text-amber-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>16:57:04</span>
            </div>

            <!-- Location Address with Pin -->
            <div class="flex items-start gap-1.5 text-neutral-900 text-[10.5px] font-medium leading-tight">
                <svg class="w-4 h-4 text-amber-900 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                <span>Jln.cendrawasih NO.193B,Sanggarahan,condongcatur</span>
            </div>

            <!-- Employee Verification Card with Approval Action -->
            <div class="w-full p-2.5 bg-orange-400/40 border border-white/30 rounded-2xl flex items-center justify-between mt-2">
                <div class="flex items-center space-x-2.5">
                    <div class="w-10 h-10 rounded-xl bg-neutral-200 border border-neutral-300 overflow-hidden flex items-center justify-center font-bold text-neutral-600 text-xs shadow-inner">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <span class="text-[10px] text-neutral-800 font-bold block">Keterangan</span>
                        <span class="text-xs font-black text-neutral-950 block">sudah absen</span>
                    </div>
                </div>

                <!-- Approval Switch / Button matching Figma -->
                <button type="button" 
                        onclick="toggleApproval(this)"
                        class="px-4 py-1.5 rounded-full text-xs font-black transition-all bg-[#0084FF] hover:bg-blue-600 text-white shadow-md flex items-center gap-1 active:scale-95">
                    <span>✓</span>
                    <span>Disetujui</span>
                </button>
            </div>
        </div>

        <!-- ================= ITEM 2 ================= -->
        <div class="space-y-2 border-b border-neutral-900/15 pb-4">
            <div class="border-b border-neutral-900/25 pb-1">
                <h2 class="text-xs sm:text-sm font-black text-neutral-950 tracking-wide">
                    Jum'at, 16 Desember 2022
                </h2>
            </div>

            <p class="text-[11px] font-semibold text-neutral-800">
                Syahlaariska@gmail.com
            </p>

            <div class="flex items-center gap-1.5 text-neutral-900 text-xs font-bold">
                <svg class="w-4 h-4 text-amber-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>16:57:04</span>
            </div>

            <div class="flex items-start gap-1.5 text-neutral-900 text-[10.5px] font-medium leading-tight">
                <svg class="w-4 h-4 text-amber-900 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                <span>Jln.cendrawasih NO.193B,Sanggarahan,condongcatur</span>
            </div>

            <div class="w-full p-2.5 bg-orange-400/40 border border-white/30 rounded-2xl flex items-center justify-between mt-2">
                <div class="flex items-center space-x-2.5">
                    <div class="w-10 h-10 rounded-xl bg-neutral-200 border border-neutral-300 overflow-hidden flex items-center justify-center font-bold text-neutral-600 text-xs shadow-inner">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <span class="text-[10px] text-neutral-800 font-bold block">Keterangan</span>
                        <span class="text-xs font-black text-neutral-950 block">sudah absen</span>
                    </div>
                </div>

                <button type="button" 
                        onclick="toggleApproval(this)"
                        class="px-4 py-1.5 rounded-full text-xs font-black transition-all bg-[#0084FF] hover:bg-blue-600 text-white shadow-md flex items-center gap-1 active:scale-95">
                    <span>✓</span>
                    <span>Disetujui</span>
                </button>
            </div>
        </div>

    </div>

    <!-- Quick Navigation / Back Link -->
    <div class="w-full pt-2 flex justify-center">
        <a href="{{ route('owner.dashboard') }}" class="text-[11px] font-bold text-neutral-900/80 hover:text-neutral-950 flex items-center gap-1.5 bg-white/40 hover:bg-white/70 px-4 py-1.5 rounded-full transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

</div>

<script>
    function toggleApproval(btn) {
        if (btn.classList.contains('bg-[#0084FF]')) {
            btn.className = 'px-4 py-1.5 rounded-full text-xs font-black transition-all bg-emerald-600 text-white shadow-md flex items-center gap-1';
            btn.innerHTML = '<span>✓</span><span>Telah Disetujui</span>';
        } else {
            btn.className = 'px-4 py-1.5 rounded-full text-xs font-black transition-all bg-[#0084FF] text-white shadow-md flex items-center gap-1';
            btn.innerHTML = '<span>✓</span><span>Disetujui</span>';
        }
    }
</script>
@endsection