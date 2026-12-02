@extends('layouts.web', [
    'title' => 'Riwayat Absensi Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Riwayat Absensi Harian',
    'pageSubheading' => 'Pantau waktu check-in, check-out, validasi wajah, dan lokasi GPS karyawan'
])

@section('content')
<div class="space-y-5">

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('web.owner.attendance-history') }}" class="flex flex-wrap items-center gap-2.5">
            <label class="text-xs font-bold text-neutral-600">Tanggal:</label>
            <input type="date" name="date" value="{{ $selectedDate }}"
                   class="px-3.5 py-2 rounded-xl border border-neutral-200 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-[#F99C19]">
            <button type="submit" class="px-4 py-2 rounded-xl bg-neutral-900 hover:bg-black text-white text-xs font-bold transition">
                Tampilkan
            </button>
        </form>

        <div class="relative min-w-[220px]">
            <input type="text" id="historySearch" placeholder="Filter nama atau status..."
                   class="w-full pl-9 pr-4 py-2 rounded-xl border border-neutral-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#F99C19]">
            <span class="absolute left-3 top-2 text-neutral-400">🔍</span>
        </div>
    </div>

    <!-- Attendance History Table -->
    <div class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-neutral-50 text-neutral-500 uppercase text-[10px] font-extrabold border-b border-neutral-200/70">
                    <tr>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-4 py-3.5">Divisi</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Jam Masuk</th>
                        <th class="px-4 py-3.5">Jam Pulang</th>
                        <th class="px-4 py-3.5">Face Match</th>
                        <th class="px-4 py-3.5">Geofence</th>
                        <th class="px-5 py-3.5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach($records as $rec)
                        <tr class="history-row hover:bg-neutral-50/70 transition" data-search="{{ strtolower($rec['name'] . ' ' . $rec['status'] . ' ' . $rec['role']) }}">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-neutral-900">{{ $rec['name'] }}</p>
                                <p class="text-[10px] text-neutral-400">{{ $rec['email'] }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-neutral-600">{{ $rec['role'] }}</td>
                            <td class="px-4 py-3.5 text-neutral-700 font-medium">{{ $rec['date'] }}</td>
                            <td class="px-4 py-3.5 font-bold text-neutral-900">{{ $rec['check_in'] }}</td>
                            <td class="px-4 py-3.5 text-neutral-700">{{ $rec['check_out'] }}</td>
                            <td class="px-4 py-3.5">
                                @if($rec['face_score'])
                                    <span class="px-2 py-0.5 rounded-full bg-neutral-100 font-bold text-[10px] text-neutral-700">{{ $rec['face_score'] }}%</span>
                                @else
                                    <span class="text-neutral-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($rec['is_location_valid'])
                                    <span class="text-emerald-600 font-bold text-[11px]">✓ Dalam Radius</span>
                                @else
                                    <span class="text-red-600 font-bold text-[11px]">✕ Luar Radius</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($rec['status'] === 'hadir')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tepat Waktu</span>
                                @elseif($rec['status'] === 'terlambat')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Terlambat</span>
                                @elseif(in_array($rec['status'], ['izin', 'sakit']))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-100 text-sky-700">{{ ucfirst($rec['status']) }}</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-neutral-100 text-neutral-500">Belum Absen</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('historySearch')?.addEventListener('input', function (e) {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('.history-row').forEach(row => {
            row.style.display = row.dataset.search.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
