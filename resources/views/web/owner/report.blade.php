@extends('layouts.web', [
    'title' => 'Laporan Divisi Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Laporan Karyawan & Analitik Divisi',
    'pageSubheading' => 'Perbandingan kedisiplinan tim Kitchen dan Bar (Part-time & Full-time)'
])

@section('content')
<div class="space-y-6">

    <!-- Top Summary Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-[#FFF6E9] border border-amber-200 rounded-2xl p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-amber-900">Total Karyawan</p>
                <p class="text-3xl font-extrabold text-neutral-900 mt-1">{{ $staff->count() }}</p>
            </div>
            <span class="text-2xl">👥</span>
        </div>
        <div class="bg-white border border-neutral-200/80 rounded-2xl p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-neutral-500">Part-time (Kitchen & Bar)</p>
                <p class="text-3xl font-extrabold text-neutral-900 mt-1">{{ $staff->where('type', 'Part-time')->count() }}</p>
            </div>
            <span class="text-2xl">⏱️</span>
        </div>
        <div class="bg-white border border-neutral-200/80 rounded-2xl p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-neutral-500">Full-time (Kitchen & Bar)</p>
                <p class="text-3xl font-extrabold text-neutral-900 mt-1">{{ $staff->where('type', 'Full-time')->count() }}</p>
            </div>
            <span class="text-2xl">☕</span>
        </div>
    </div>

    <!-- Division Comparison Chart -->
    <div class="bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-sm font-extrabold text-neutral-900">Grafik Perbandingan Kehadiran per Kategori Divisi</h2>
                <p class="text-xs text-neutral-500">Akumulasi hari tepat waktu vs keterlambatan dalam bulan berjalan</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-amber-800">
                {{ \Carbon\Carbon::create(null, $month, 1)->locale('id')->isoFormat('MMMM') }} {{ $year }}
            </span>
        </div>
        <div class="h-72">
            <canvas id="divisionReportChart"></canvas>
        </div>
    </div>

    <!-- 2x2 Grid Category Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($groups as $group)
            <div class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 bg-neutral-50 border-b border-neutral-200/70 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-neutral-900">{{ $group['title'] }}</h3>
                        <p class="text-[11px] text-neutral-500">{{ $group['members']->count() }} karyawan terdaftar</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold">
                        {{ $group['members']->count() }} Orang
                    </span>
                </div>
                <div class="divide-y divide-neutral-100">
                    @foreach($group['members'] as $m)
                        <div class="px-5 py-3 flex items-center justify-between text-xs hover:bg-neutral-50/70">
                            <div>
                                <p class="font-bold text-neutral-900">{{ $m['name'] }}</p>
                                <p class="text-[10px] text-neutral-400">{{ $m['email'] }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                                    {{ $m['hadir_bulan'] }} hadir
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold text-[11px]">
                                    {{ $m['terlambat_bulan'] }} telat
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection

@push('scripts')
<script>
    const divData = @json($divisionChart);

    new Chart(document.getElementById('divisionReportChart'), {
        type: 'bar',
        data: {
            labels: divData.labels,
            datasets: [
                {
                    label: 'Total Hari Tepat Waktu',
                    data: divData.hadir,
                    backgroundColor: '#10B981',
                    borderRadius: 6,
                    barPercentage: 0.65
                },
                {
                    label: 'Total Keterlambatan',
                    data: divData.terlambat,
                    backgroundColor: '#F99C19',
                    borderRadius: 6,
                    barPercentage: 0.65
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' } }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#F1F1EF' } }
            }
        }
    });
</script>
@endpush
