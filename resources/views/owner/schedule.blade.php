@extends('layouts.app', [
    'title' => 'Jadwal Shift - Coffee Carakita',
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
    <div class="flex-1 px-5 pt-1 pb-4 flex flex-col overflow-y-auto no-scrollbar space-y-4">
        <div>
            <div class="pb-2">
                <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-neutral-700 hover:text-neutral-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="text-center py-1 mb-3">
                <h1 class="text-sm font-black text-neutral-950 uppercase tracking-wider">JADWAL SHIFT</h1>
                <p class="text-[10px] text-neutral-400">Upload file PDF jadwal untuk staf kedai</p>
            </div>

            @if(session('success'))
                <div class="mb-3 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-3 p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-[11px] font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Real Upload Form -->
            <form action="{{ route('owner.schedule.store') }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 bg-neutral-50 border border-neutral-200/80 rounded-2xl p-3.5">
                @csrf
                <input type="text" name="title" placeholder="Judul jadwal (misal: Shift Minggu Ini)"
                       class="w-full px-3 py-2 rounded-xl border border-neutral-200 bg-white text-xs focus:outline-none focus:ring-1 focus:ring-[#F99C19]">
                <input type="text" name="period" value="{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM Y') }}"
                       class="w-full px-3 py-2 rounded-xl border border-neutral-200 bg-white text-xs focus:outline-none focus:ring-1 focus:ring-[#F99C19]">

                <label for="schedulePdfInput" class="cursor-pointer block">
                    <div class="w-full py-2.5 px-3 bg-white border border-dashed border-amber-400 rounded-xl text-[11px] font-bold text-neutral-700 text-center">
                        <span id="selectedPdfLabel">📄 Pilih File Jadwal (.pdf)</span>
                    </div>
                    <input type="file" name="schedule_pdf" id="schedulePdfInput" accept=".pdf,application/pdf" required class="hidden"
                           onchange="document.getElementById('selectedPdfLabel').textContent = '📄 ' + (this.files[0]?.name || 'Pilih File Jadwal (.pdf)')">
                </label>

                <button type="submit"
                        class="w-full py-3 bg-[#F99C19] hover:bg-[#E28608] active:scale-98 text-white font-bold text-xs tracking-wide rounded-xl shadow-md text-center transition">
                    Upload Jadwal PDF
                </button>
            </form>
        </div>

        <!-- Uploaded Schedules List -->
        <div class="space-y-2">
            <h2 class="text-[11px] font-black text-neutral-700 uppercase tracking-wider">Jadwal Terunggah</h2>
            @forelse($schedules ?? collect() as $sch)
                <div class="p-3 rounded-2xl border border-neutral-200/80 bg-white flex items-center justify-between gap-2 shadow-2xs">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-neutral-900 truncate">{{ $sch['title'] }}</p>
                        <p class="text-[10px] text-neutral-400 truncate">{{ $sch['period'] }} • {{ $sch['original_name'] }}</p>
                    </div>
                    <a href="{{ route('schedules.download', $sch['id']) }}"
                       class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">
                        Unduh
                    </a>
                </div>
            @empty
                <p class="text-[11px] text-neutral-400 text-center py-4">Belum ada file jadwal tersimpan.</p>
            @endforelse
        </div>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>
</div>
@endsection
