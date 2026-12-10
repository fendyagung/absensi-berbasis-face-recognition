@extends('layouts.web', [
    'title' => 'Dashboard Finance Web - Coffee Carakita',
    'activeRole' => 'finance',
    'pageHeading' => 'Dashboard Finance & Rekap Payroll',
    'pageSubheading' => 'Analisis kehadiran bulanan, kepatuhan target penggajian, dan ekspor Excel/CSV'
])

@section('content')
<div class="space-y-6">

    <!-- Filter Period & Export Actions -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-neutral-200/80 shadow-xs flex flex-wrap items-center justify-between gap-4 no-print">
        <form method="GET" action="{{ route('web.finance.dashboard') }}" class="flex flex-wrap items-center gap-2.5 text-xs">
            <span class="font-bold text-neutral-600">Periode:</span>
            <select name="month" class="bg-neutral-100 text-neutral-900 rounded-xl px-3.5 py-2 font-bold border border-neutral-200 focus:outline-none focus:ring-2 focus:ring-[#F99C19]">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ (int)$month === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m, 1)->locale('id')->isoFormat('MMMM') }}
                    </option>
                @endfor
            </select>

            <select name="year" class="bg-neutral-100 text-neutral-900 rounded-xl px-3.5 py-2 font-bold border border-neutral-200 focus:outline-none focus:ring-2 focus:ring-[#F99C19]">
                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ (int)$year === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="px-4 py-2 bg-neutral-900 hover:bg-black text-white font-bold rounded-xl transition">
                Terapkan Filter
            </button>
        </form>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('finance.export', ['month' => $month, 'year' => $year]) }}"
               class="px-4 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white text-xs font-extrabold shadow-xs flex items-center gap-1.5 transition">
                <span>📥</span>
                <span>Download Excel / CSV</span>
            </a>
            <button type="button" onclick="window.print()"
                    class="px-4 py-2 rounded-xl bg-neutral-100 hover:bg-neutral-200 border border-neutral-200 text-neutral-700 text-xs font-bold transition">
                🖨️ Cetak Laporan
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
            <p class="text-xs font-bold text-neutral-500">Total Karyawan</p>
            <p class="text-3xl font-extrabold text-neutral-900 mt-1">{{ $totals['staff'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Masuk daftar payroll</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
            <p class="text-xs font-bold text-neutral-500">Akumulasi Tepat Waktu</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totals['hadir'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Total hari masuk tepat waktu</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
            <p class="text-xs font-bold text-neutral-500">Akumulasi Terlambat</p>
            <p class="text-3xl font-extrabold text-[#F99C19] mt-1">{{ $totals['terlambat'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Total keterlambatan periode ini</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
            <p class="text-xs font-bold text-neutral-500">Target Penuh (≥ 20 Hari)</p>
            <p class="text-3xl font-extrabold text-neutral-900 mt-1">{{ $totals['target_penuh'] }}</p>
            <p class="text-[11px] text-emerald-600 font-semibold mt-1">{{ $totals['proporsional'] }} staf proporsional</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Stacked Bar Chart: Perbandingan Kehadiran per Karyawan -->
        <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs">
            <div class="mb-4">
                <h2 class="text-sm font-extrabold text-neutral-900">Grafik Kehadiran & Keterlambatan per Karyawan</h2>
                <p class="text-xs text-neutral-500">
                    Periode {{ \Carbon\Carbon::create(null, (int)$month, 1)->locale('id')->isoFormat('MMMM') }} {{ $year }}
                </p>
            </div>
            <div class="h-72">
                <canvas id="financePayrollChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart: Target Penuh vs Proporsional -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-neutral-900">Status Target Penggajian</h2>
                <p class="text-xs text-neutral-500">Ambang batas target penuh minimal 20 hari kerja</p>
            </div>
            <div class="h-56 my-3 flex items-center justify-center">
                <canvas id="financeComplianceChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-2 text-[11px] font-bold pt-2 border-t border-neutral-100">
                <div class="p-2 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-between">
                    <span>Target Penuh</span>
                    <span>{{ $totals['target_penuh'] }}</span>
                </div>
                <div class="p-2 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-between">
                    <span>Proporsional</span>
                    <span>{{ $totals['proporsional'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Rekap Table -->
    <div class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-neutral-900">Tabel Rekapitulasi Gaji & Kehadiran</h2>
                <p class="text-xs text-neutral-500">Dasar perhitungan payroll bulanan Coffee Carakita</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-neutral-50 text-neutral-500 uppercase text-[10px] font-extrabold border-b border-neutral-200/70">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-4 py-3.5">Nama Karyawan</th>
                        <th class="px-4 py-3.5">Posisi / Role</th>
                        <th class="px-4 py-3.5 text-center">Tepat Waktu</th>
                        <th class="px-4 py-3.5 text-center">Terlambat</th>
                        <th class="px-4 py-3.5 text-center">Total Kehadiran</th>
                        <th class="px-5 py-3.5 text-right">Status Penggajian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse($summary->values() as $idx => $row)
                        <tr class="hover:bg-neutral-50/70 transition">
                            <td class="px-5 py-3.5 text-neutral-400 font-bold">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-neutral-900">{{ $row['user']->name }}</p>
                                <p class="text-[10px] text-neutral-400">{{ $row['user']->email ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-neutral-600 font-medium">{{ $row['user']->role ?? 'STAFF' }}</td>
                            <td class="px-4 py-3.5 text-center font-extrabold text-emerald-600">{{ $row['hadir'] }} hari</td>
                            <td class="px-4 py-3.5 text-center font-extrabold text-[#F99C19]">{{ $row['terlambat'] }} kali</td>
                            <td class="px-4 py-3.5 text-center font-extrabold text-neutral-900">{{ $row['total_kehadiran'] }} hari</td>
                            <td class="px-5 py-3.5 text-right">
                                @if($row['status_gaji'] === 'Target Penuh')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Target Penuh</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Proporsional</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-neutral-400">Belum ada data kehadiran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const payrollData = @json($payrollChart);
    const complianceData = @json($complianceChart);

    // 1. Stacked Bar Chart per Karyawan
    new Chart(document.getElementById('financePayrollChart'), {
        type: 'bar',
        data: {
            labels: payrollData.labels,
            datasets: [
                {
                    label: 'Tepat Waktu (Hari)',
                    data: payrollData.hadir,
                    backgroundColor: '#10B981',
                    borderRadius: 4
                },
                {
                    label: 'Terlambat (Kali)',
                    data: payrollData.terlambat,
                    backgroundColor: '#F99C19',
                    borderRadius: 4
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
                x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 } } },
                y: { stacked: true, beginAtZero: true, grid: { color: '#F1F1EF' } }
            }
        }
    });

    // 2. Doughnut Chart Status Target Penggajian
    new Chart(document.getElementById('financeComplianceChart'), {
        type: 'doughnut',
        data: {
            labels: complianceData.labels,
            datasets: [{
                data: complianceData.data,
                backgroundColor: ['#10B981', '#F99C19'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush
