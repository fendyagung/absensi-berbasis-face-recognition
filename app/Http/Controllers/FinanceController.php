<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    /**
     * Dashboard Keuangan (Rekap Absensi & Penggajian)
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

        $monthName = Carbon::create(null, (int)$month, 1)->isoFormat('MMMM');
        $fileName = "Rekap_Presensi_Carakita_{$monthName}_{$year}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($employees, $monthName, $year) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM agar terbaca sempurna di Microsoft Excel (tidak rusak karakternya)
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Laporan
            fputcsv($file, ['LAPORAN REKAP KEHADIRAN KARYAWAN COFFEE CARAKITA']);
            fputcsv($file, ["Periode: {$monthName} {$year}"]);
            fputcsv($file, ['Lokasi: Kopi CaraKita, Condongcatur, Sleman, Yogyakarta']);
            fputcsv($file, []); // Baris kosong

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

            foreach ($employees as $index => $emp) {
                $hadir = $emp->attendances->where('status', 'hadir')->count();
                $terlambat = $emp->attendances->where('status', 'terlambat')->count();
                $total = $hadir + $terlambat;

                fputcsv($file, [
                    $index + 1,
                    $emp->name,
                    strtoupper($emp->role),
                    $emp->email,
                    $emp->phone_number ?? '-',
                    $hadir,
                    $terlambat,
                    $total,
                    $total >= 20 ? 'Target Penuh' : 'Proporsional'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
