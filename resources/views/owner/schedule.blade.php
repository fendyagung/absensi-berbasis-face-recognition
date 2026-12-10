@extends('layouts.app', [
    'title' => 'Up Schedule - Jadwal Coffee Carakita',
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

            <!-- Page Title matching Figma: JADWAL (Centered Bold) -->
            <div class="text-center py-2 mb-4">
                <h1 class="text-sm font-black text-neutral-950 uppercase tracking-wider">
                    JADWAL
                </h1>
            </div>

            <!-- Upload Jadwal PDF Prominent Button matching Figma -->
            <div class="w-full pt-1">
                <label for="schedulePdfInput" class="cursor-pointer block">
                    <div class="w-full py-3.5 bg-[#F99C19] hover:bg-[#E28608] active:scale-98 text-white font-bold text-xs sm:text-sm tracking-wide rounded-xl shadow-md text-center transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span>Upload Jadwal PDF</span>
                    </div>
                    <input type="file" id="schedulePdfInput" accept=".pdf" class="hidden" onchange="handleScheduleUpload(this)">
                </label>
            </div>

            <!-- Upload Success/Notification Banner -->
            <div id="uploadFeedback" class="mt-4 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-neutral-800 text-xs hidden animate-fade-in">
                <div class="flex items-center gap-2">
                    <span class="text-amber-600 font-bold">📄</span>
                    <div>
                        <span id="fileName" class="font-bold text-neutral-900 block text-xs">Jadwal_Shift_November_2026.pdf</span>
                        <span class="text-[10px] text-neutral-500">File jadwal PDF berhasil diunggah untuk staf.</span>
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

@push('scripts')
<script>
    function handleScheduleUpload(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('fileName').innerText = file.name;
            document.getElementById('uploadFeedback').classList.remove('hidden');
        }
    }
</script>
@endpush
