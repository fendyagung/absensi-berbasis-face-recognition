@extends('layouts.app', [
    'title' => 'Dashboard Finance - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80'
])

@section('content')
<div class="w-full h-full min-h-[720px] bg-neutral-50 flex flex-col justify-between">
    
    <!-- Top Header (Diselaraskan dengan Tema Warm Amber / Kuning Emas Khas Owner & Staf) -->
    <div class="bg-gradient-to-r from-amber-400 to-yellow-500 px-6 pt-3 pb-6 rounded-b-[28px] shadow-sm select-none">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full border-2 border-white shadow bg-neutral-900 text-amber-400 font-black flex items-center justify-center text-lg">
                    💰
                </div>
                <div>
                    <h2 class="text-xs font-black tracking-wide uppercase text-neutral-950">
                        FINANCE CARAKITA
                    </h2>
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-black/10 text-neutral-900 mt-0.5">
                        Rekap Absensi & Gaji
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="w-9 h-9 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center text-neutral-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>

        <!-- Filter Periode Bulan -->
        <div class="mt-4 bg-white/95 backdrop-blur rounded-2xl p-3 border border-amber-100 shadow-sm">
            <form method="GET" action="{{ route('finance.dashboard') }}" class="flex items-center gap-2 text-xs">
                <select name="month" class="flex-1 bg-neutral-100 text-neutral-900 rounded-xl px-2.5 py-1.5 font-bold border border-neutral-200 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            Bulan {{ \Carbon\Carbon::create(null, $m, 1)->isoFormat('MMMM') }}
                        </option>
                    @endfor
                </select>

                <select name="year" class="w-24 bg-neutral-100 text-neutral-900 rounded-xl px-2.5 py-1.5 font-bold border border-neutral-200 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <button type="submit" class="px-3.5 py-1.5 bg-neutral-900 hover:bg-black text-white font-black rounded-xl transition shadow-xs">
                    Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content: Laporan Rekap Kehadiran Karyawan -->
    <div class="flex-1 px-5 py-4 space-y-4 overflow-y-auto no-scrollbar">
        
        <div class="bg-white rounded-2xl p-4 border border-amber-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-xs font-black text-neutral-900 uppercase tracking-wider">
                        Rekap Kehadiran Barista / Staf
                    </h3>
                    <p class="text-[10px] text-neutral-400">Data otomatis dihitung untuk dasar gaji</p>
                </div>
                
                <div class="flex items-center space-x-1.5">
                    <!-- Tombol Download Excel CSV -->
                    <a href="{{ route('finance.export', ['month' => $month, 'year' => $year]) }}" 
                       class="text-[10px] font-black text-neutral-950 bg-amber-400 hover:bg-amber-500 px-3 py-1.5 rounded-xl border border-amber-500/40 transition flex items-center gap-1.5 shadow-2xs">
                        <span>📥</span>
                        <span>Download Excel</span>
                    </a>

                    <!-- Tombol Print -->
                    <button onclick="window.print()" class="text-[10px] font-bold text-neutral-700 bg-neutral-100 px-2.5 py-1.5 rounded-xl border border-neutral-200 hover:bg-neutral-200 transition">
                        🖨️ Cetak
                    </button>
                </div>
            </div>

            @if($summary->isEmpty())
                <p class="text-xs text-neutral-400 text-center py-6">Belum ada data staf.</p>
            @else
                <div class="space-y-3">
                    @foreach($summary as $row)
                        <div class="p-3.5 rounded-2xl bg-neutral-50/80 border border-neutral-100 text-xs space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-neutral-900 text-sm tracking-tight">{{ $row['user']->name }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 uppercase">
                                    {{ $row['user']->role }}
                                </span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center pt-1 border-t border-neutral-200/60">
                                <div class="bg-white p-2 rounded-xl border border-neutral-100 shadow-2xs">
                                    <span class="text-[10px] font-bold text-neutral-400 block">Tepat Waktu</span>
                                    <span class="font-black text-emerald-600 text-sm">{{ $row['hadir'] }}</span>
                                </div>
                                <div class="bg-white p-2 rounded-xl border border-neutral-100 shadow-2xs">
                                    <span class="text-[10px] font-bold text-neutral-400 block">Terlambat</span>
                                    <span class="font-black text-amber-500 text-sm">{{ $row['terlambat'] }}</span>
                                </div>
                                <div class="bg-white p-2 rounded-xl border border-neutral-100 shadow-2xs">
                                    <span class="text-[10px] font-bold text-neutral-400 block">Total Hadir</span>
                                    <span class="font-black text-neutral-900 text-sm">{{ $row['total_kehadiran'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
