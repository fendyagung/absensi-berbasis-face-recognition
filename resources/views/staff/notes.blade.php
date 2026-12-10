@extends('layouts.app', [
    'title' => 'Catatan Shift - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-white'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-white flex flex-col justify-between relative select-none">

    <!-- Top Status Bar (00:00) -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 text-neutral-900 shrink-0">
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

    <!-- Main Body -->
    <div class="flex-1 px-5 pt-2 pb-4 overflow-y-auto no-scrollbar space-y-3.5">
        <div class="flex items-center justify-between">
            <a href="{{ route('staff.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-neutral-700 hover:text-neutral-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali</span>
            </a>
            <span class="text-xs font-black text-neutral-900 uppercase tracking-wider">Catatan Shift</span>
        </div>

        @if(session('success'))
            <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- Quick Staff Note Form -->
        <form action="{{ route('staff.notes.store') }}" method="POST" class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-200/80 space-y-2">
            @csrf
            <input type="text" name="title" required placeholder="Judul catatan shift (misal: Serah Terima Bar)..."
                   class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-400">
            <textarea name="content" rows="2" required placeholder="Tulis catatan stok atau kondisi alat..."
                      class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400"></textarea>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white text-xs font-bold shadow-xs transition">
                + Simpan Catatan Shift
            </button>
        </form>

        <!-- Notes Feed -->
        <div class="space-y-2.5">
            @forelse($notes ?? collect() as $note)
                <div class="p-3.5 rounded-2xl border border-neutral-200/80 bg-white shadow-2xs space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase {{ $note['author_role'] === 'owner' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $note['category'] }}
                        </span>
                        <span class="text-[10px] text-neutral-400">{{ $note['created_at'] }}</span>
                    </div>
                    <h3 class="text-xs font-black text-neutral-900">{{ $note['title'] }}</h3>
                    <p class="text-[11px] text-neutral-600 leading-relaxed">{{ $note['content'] }}</p>
                    <p class="text-[10px] text-neutral-400 font-semibold pt-0.5">Oleh {{ $note['author_name'] }}</p>
                </div>
            @empty
                <p class="text-xs text-neutral-400 text-center py-6">Belum ada catatan operasional.</p>
            @endforelse
        </div>
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>
</div>
@endsection
