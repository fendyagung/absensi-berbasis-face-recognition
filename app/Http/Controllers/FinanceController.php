<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    /**
     * Resolve user Finance yang aktif (Auth DB, demo session, atau preview)
     */
    private function resolveFinanceUser(Request $request): object
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $demo = $request->session()->get('demo_user');
        if (is_array($demo) && !empty($demo['name'])) {
            return (object) $demo;
        }

        return (object) [
            'id' => 2,
            'name' => 'Finance Carakita',
            'email' => 'finance@carakita.com',
            'role' => 'finance',
        ];
    }

    /**
     * Ambil ringkasan presensi bulanan untuk dashboard & export
     */
    private function buildMonthlySummary(int $month, int $year, bool &$isDemoData = false): Collection
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        try {
            $employees = User::where('role', 'staff')
                ->with(['attendances' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate]);
                }])
                ->get();

            if ($employees->isNotEmpty()) {
                return $employees->map(function ($emp) {
                    $hadir = $emp->attendances->where('status', 'hadir')->count();
                    $terlambat = $emp->attendances->where('status', 'terlambat')->count();
                    $totalKehadiran = $hadir + $terlambat;

                    return [
                        'user' => $emp,
                        'hadir' => $hadir,
                        'terlambat' => $terlambat,
                        'total_kehadiran' => $totalKehadiran,
                        'status_gaji' => $totalKehadiran >= 20 ? 'Target Penuh' : 'Proporsional',
                    ];
                });
            }
        } catch (\Throwable $e) {
            $isDemoData = true;
        }

        $isDemoData = true;
        $demoRows = [
            ['name' => 'Diva Cahya', 'role' => 'Full-time Bar', 'email' => 'divacahya@gmail.com', 'phone_number' => '081234567892', 'hadir' => 23, 'terlambat' => 0],
            ['name' => 'Renja', 'role' => 'Full-time Kitchen', 'email' => 'renja@carakita.com', 'phone_number' => '081234560005', 'hadir' => 22, 'terlambat' => 1],
            ['name' => 'Syahla', 'role' => 'Full-time Bar', 'email' => 'syahla@carakita.com', 'phone_number' => '081234560011', 'hadir' => 21, 'terlambat' => 2],
            ['name' => 'Gigih', 'role' => 'Full-time Bar', 'email' => 'gigih@carakita.com', 'phone_number' => '081234560012', 'hadir' => 20, 'terlambat' => 3],
            ['name' => 'Oca', 'role' => 'Part-time Kitchen', 'email' => 'oca@carakita.com', 'phone_number' => '081234560003', 'hadir' => 19, 'terlambat' => 1],
            ['name' => 'Awa', 'role' => 'Part-time Bar', 'email' => 'awa@carakita.com', 'phone_number' => '081234560008', 'hadir' => 18, 'terlambat' => 1],
            ['name' => 'Lala', 'role' => 'Part-time Kitchen', 'email' => 'lala@carakita.com', 'phone_number' => '081234560004', 'hadir' => 17, 'terlambat' => 2],
            ['name' => 'Zaim', 'role' => 'Part-time Bar', 'email' => 'zaim@carakita.com', 'phone_number' => '081234560010', 'hadir' => 17, 'terlambat' => 1],
            ['name' => 'Bimbi', 'role' => 'Part-time Kitchen', 'email' => 'bimbi@carakita.com', 'phone_number' => '081234560001', 'hadir' => 16, 'terlambat' => 2],
            ['name' => 'Sarah', 'role' => 'Part-time Bar', 'email' => 'sarah@carakita.com', 'phone_number' => '081234560007', 'hadir' => 16, 'terlambat' => 4],
            ['name' => 'Angga', 'role' => 'Part-time Kitchen', 'email' => 'angga@carakita.com', 'phone_number' => '081234560002', 'hadir' => 15, 'terlambat' => 3],
            ['name' => 'Zul', 'role' => 'Part-time Bar', 'email' => 'zul@carakita.com', 'phone_number' => '081234560009', 'hadir' => 15, 'terlambat' => 2],
        ];

        return collect($demoRows)->map(function ($row) {
            $total = $row['hadir'] + $row['terlambat'];
            return [
                'user' => (object) [
                    'name' => $row['name'],
                    'role' => $row['role'],
                    'email' => $row['email'],
                    'phone_number' => $row['phone_number'],
                ],
                'hadir' => $row['hadir'],
                'terlambat' => $row['terlambat'],
                'total_kehadiran' => $total,
                'status_gaji' => $total >= 20 ? 'Target Penuh' : 'Proporsional',
            ];
        });
    }

    /**
     * Dashboard Keuangan Versi Web Desktop + Grafik Chart.js
     */
    public function webDashboard(Request $request)
    {
        $user = $this->resolveFinanceUser($request);
        $month = (int) $request->query('month', Carbon::now()->month);
        $year = (int) $request->query('year', Carbon::now()->year);
        $isDemoData = false;

        $summary = $this->buildMonthlySummary($month, $year, $isDemoData);

        $totals = [
            'staff' => $summary->count(),
            'hadir' => $summary->sum('hadir'),
            'terlambat' => $summary->sum('terlambat'),
            'total_kehadiran' => $summary->sum('total_kehadiran'),
            'target_penuh' => $summary->where('status_gaji', 'Target Penuh')->count(),
            'proporsional' => $summary->where('status_gaji', 'Proporsional')->count(),
        ];

        $payrollChart = [
            'labels' => $summary->map(fn($r) => $r['user']->name)->values()->toArray(),
            'hadir' => $summary->pluck('hadir')->values()->toArray(),
            'terlambat' => $summary->pluck('terlambat')->values()->toArray(),
        ];

        $complianceChart = [
            'labels' => ['Target Penuh (≥ 20 hari)', 'Proporsional (< 20 hari)'],
            'data' => [$totals['target_penuh'], $totals['proporsional']],
        ];

        return view('web.finance.dashboard', compact(
            'user',
            'summary',
            'month',
            'year',
            'totals',
            'payrollChart',
            'complianceChart',
            'isDemoData'
        ));
    }

    /**
     * Dashboard Keuangan (Rekap Absensi & Penggajian - Versi Mobile)
     */
    public function dashboard(Request $request)
    {
        $month = $request->query('month', Carbon::now()->month);
        $year = $request->query('year', Carbon::now()->year);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        try {
            $employees = User::where('role', 'staff')
                ->with(['attendances' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate]);
                }])
                ->get();
        } catch (\Throwable $e) {
            $employees = collect();
        }

        $summary = $employees->map(function ($emp) {
            $hadir = $emp->attendances->where('status', 'hadir')->count();
            $terlambat = $emp->attendances->where('status', 'terlambat')->count();
            $totalKehadiran = $hadir + $terlambat;

            return [
                'user' => $emp,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'total_kehadiran' => $totalKehadiran,
            ];
        });

        return view('finance.dashboard', compact('summary', 'month', 'year'));
    }

    /**
     * Ekspor Rekap Kehadiran ke Excel / CSV untuk Payroll
     */
    public function export(Request $request)
    {
        $month = (int) $request->query('month', Carbon::now()->month);
        $year = (int) $request->query('year', Carbon::now()->year);
        $isDemoData = false;
        $summary = $this->buildMonthlySummary($month, $year, $isDemoData);

        $monthName = Carbon::create(null, $month, 1)->isoFormat('MMMM');
        $fileName = "Rekap_Presensi_Carakita_{$monthName}_{$year}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($summary, $monthName, $year) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca sempurna di Microsoft Excel (tidak rusak karakternya)
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Laporan
            fputcsv($file, ['LAPORAN REKAP KEHADIRAN KARYAWAN COFFEE CARAKITA']);
            fputcsv($file, ["Periode: {$monthName} {$year}"]);
            fputcsv($file, ['Lokasi: Kopi CaraKita, Condongcatur, Sleman, Yogyakarta']);
            fputcsv($file, []);

            // Kolom Tabel
            fputcsv($file, [
                'No',
                'Nama Karyawan',
                'Posisi / Role',
                'Email',
                'No Telepon',
                'Tepat Waktu (Hari)',
                'Terlambat (Kali)',
                'Total Kehadiran',
                'Status Penggajian'
            ]);

            foreach ($summary->values() as $index => $row) {
                $emp = $row['user'];
                fputcsv($file, [
                    $index + 1,
                    $emp->name,
                    strtoupper($emp->role ?? 'STAFF'),
                    $emp->email ?? '-',
                    $emp->phone_number ?? '-',
                    $row['hadir'],
                    $row['terlambat'],
                    $row['total_kehadiran'],
                    $row['status_gaji']
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
