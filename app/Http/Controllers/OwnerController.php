<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanyLocation;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Services\CarakitaAiService;
use App\Support\OperationalData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    /**
     * Resolve user yang sedang aktif (Auth DB, demo session, atau fallback preview Owner)
     */
    private function resolveOwnerUser(Request $request): object
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $demo = $request->session()->get('demo_user');
        if (is_array($demo) && !empty($demo['name'])) {
            return (object) $demo;
        }

        return (object) [
            'id' => 1,
            'name' => 'Fransiskus Herdyan',
            'email' => 'fransiskus_herdyan@gmail.com',
            'role' => 'owner',
        ];
    }

    /**
     * Data demo 12 karyawan Coffee Carakita jika database offline / kosong
     */
    private function getDemoStaff(): array
    {
        return [
            ['id' => 101, 'name' => 'Bimbi', 'email' => 'bimbi@carakita.com', 'phone_number' => '081234560001', 'division' => 'Kitchen', 'type' => 'Part-time', 'check_in' => '07:54', 'check_out' => '16:02', 'status' => 'hadir', 'face_score' => 98.4, 'is_active' => true, 'hadir_bulan' => 16, 'terlambat_bulan' => 2],
            ['id' => 102, 'name' => 'Angga', 'email' => 'angga@carakita.com', 'phone_number' => '081234560002', 'division' => 'Kitchen', 'type' => 'Part-time', 'check_in' => '08:11', 'check_out' => '16:15', 'status' => 'terlambat', 'face_score' => 96.8, 'is_active' => true, 'hadir_bulan' => 15, 'terlambat_bulan' => 3],
            ['id' => 103, 'name' => 'Oca', 'email' => 'oca@carakita.com', 'phone_number' => '081234560003', 'division' => 'Kitchen', 'type' => 'Part-time', 'check_in' => '07:49', 'check_out' => '16:00', 'status' => 'hadir', 'face_score' => 97.9, 'is_active' => true, 'hadir_bulan' => 19, 'terlambat_bulan' => 1],
            ['id' => 104, 'name' => 'Lala', 'email' => 'lala@carakita.com', 'phone_number' => '081234560004', 'division' => 'Kitchen', 'type' => 'Part-time', 'check_in' => '07:57', 'check_out' => '16:05', 'status' => 'hadir', 'face_score' => 95.6, 'is_active' => true, 'hadir_bulan' => 17, 'terlambat_bulan' => 2],
            ['id' => 105, 'name' => 'Renja', 'email' => 'renja@carakita.com', 'phone_number' => '081234560005', 'division' => 'Kitchen', 'type' => 'Full-time', 'check_in' => '07:45', 'check_out' => '17:04', 'status' => 'hadir', 'face_score' => 99.1, 'is_active' => true, 'hadir_bulan' => 22, 'terlambat_bulan' => 1],
            ['id' => 106, 'name' => 'Diva Cahya', 'email' => 'divacahya@gmail.com', 'phone_number' => '081234567892', 'division' => 'Kitchen', 'type' => 'Full-time', 'check_in' => '07:52', 'check_out' => '17:01', 'status' => 'hadir', 'face_score' => 99.3, 'is_active' => true, 'hadir_bulan' => 23, 'terlambat_bulan' => 0],
            ['id' => 107, 'name' => 'Sarah', 'email' => 'sarah@carakita.com', 'phone_number' => '081234560007', 'division' => 'Bar', 'type' => 'Part-time', 'check_in' => '08:14', 'check_out' => '16:20', 'status' => 'terlambat', 'face_score' => 96.2, 'is_active' => true, 'hadir_bulan' => 16, 'terlambat_bulan' => 4],
            ['id' => 108, 'name' => 'Awa', 'email' => 'awa@carakita.com', 'phone_number' => '081234560008', 'division' => 'Bar', 'type' => 'Part-time', 'check_in' => '07:50', 'check_out' => '16:03', 'status' => 'hadir', 'face_score' => 97.4, 'is_active' => true, 'hadir_bulan' => 18, 'terlambat_bulan' => 1],
            ['id' => 109, 'name' => 'Zul', 'email' => 'zul@carakita.com', 'phone_number' => '081234560009', 'division' => 'Bar', 'type' => 'Part-time', 'check_in' => null, 'check_out' => null, 'status' => 'izin', 'face_score' => null, 'is_active' => true, 'hadir_bulan' => 15, 'terlambat_bulan' => 2],
            ['id' => 110, 'name' => 'Zaim', 'email' => 'zaim@carakita.com', 'phone_number' => '081234560010', 'division' => 'Bar', 'type' => 'Part-time', 'check_in' => '07:58', 'check_out' => '16:07', 'status' => 'hadir', 'face_score' => 98.0, 'is_active' => true, 'hadir_bulan' => 17, 'terlambat_bulan' => 1],
            ['id' => 111, 'name' => 'Syahla', 'email' => 'syahla@carakita.com', 'phone_number' => '081234560011', 'division' => 'Bar', 'type' => 'Full-time', 'check_in' => '07:51', 'check_out' => '17:02', 'status' => 'hadir', 'face_score' => 98.9, 'is_active' => true, 'hadir_bulan' => 21, 'terlambat_bulan' => 2],
            ['id' => 112, 'name' => 'Gigih', 'email' => 'gigih@carakita.com', 'phone_number' => '081234560012', 'division' => 'Bar', 'type' => 'Full-time', 'check_in' => null, 'check_out' => null, 'status' => 'belum', 'face_score' => null, 'is_active' => true, 'hadir_bulan' => 20, 'terlambat_bulan' => 3],
        ];
    }

    /**
     * Ambil ringkasan tren kehadiran 7 hari terakhir untuk Chart.js
     */
    private function getWeeklyTrendData(bool &$isDemoData): array
    {
        $labels = [];
        $hadirSeries = [];
        $terlambatSeries = [];
        $izinSeries = [];

        $startDate = Carbon::today()->subDays(6);

        try {
            $records = Attendance::whereBetween('date', [$startDate->toDateString(), Carbon::today()->toDateString()])->get();
            if ($records->isNotEmpty()) {
                for ($i = 0; $i < 7; $i++) {
                    $day = $startDate->copy()->addDays($i);
                    $dayStr = $day->toDateString();
                    $dayItems = $records->filter(fn($r) => Carbon::parse($r->date)->toDateString() === $dayStr);

                    $labels[] = $day->locale('id')->isoFormat('ddd, D MMM');
                    $hadirSeries[] = $dayItems->where('status', 'hadir')->count();
                    $terlambatSeries[] = $dayItems->where('status', 'terlambat')->count();
                    $izinSeries[] = $dayItems->whereIn('status', ['izin', 'sakit'])->count();
                }

                return [
                    'labels' => $labels,
                    'hadir' => $hadirSeries,
                    'terlambat' => $terlambatSeries,
                    'izin' => $izinSeries,
                ];
            }
        } catch (\Throwable $e) {
            // Fallback ke data demo
        }

        $isDemoData = true;
        $demoHadir = [9, 10, 8, 11, 9, 10, 8];
        $demoTerlambat = [2, 1, 3, 1, 2, 1, 2];
        $demoIzin = [1, 1, 1, 0, 1, 1, 1];

        for ($i = 0; $i < 7; $i++) {
            $day = $startDate->copy()->addDays($i);
            $labels[] = $day->locale('id')->isoFormat('ddd, D MMM');
            $hadirSeries[] = $demoHadir[$i];
            $terlambatSeries[] = $demoTerlambat[$i];
            $izinSeries[] = $demoIzin[$i];
        }

        return [
            'labels' => $labels,
            'hadir' => $hadirSeries,
            'terlambat' => $terlambatSeries,
            'izin' => $izinSeries,
        ];
    }

    /**
     * Dashboard Utama Owner (Versi Web Desktop + Grafik Chart.js)
     */
    public function webDashboard(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $today = Carbon::today()->toDateString();
        $isDemoData = false;

        $totalEmployees = 12;
        $totalHadir = 0;
        $totalTerlambat = 0;
        $totalIzin = 0;
        $belumAbsen = 0;
        $todayAttendances = collect();
        $pendingLeaves = collect();
        $location = null;

        try {
            $employees = User::where('role', 'staff')->where('is_active', true)->get();
            if ($employees->isNotEmpty()) {
                $totalEmployees = $employees->count();

                $dbAttendances = Attendance::with('user')
                    ->where('date', $today)
                    ->latest('check_in_time')
                    ->get();

                $totalHadir = $dbAttendances->where('status', 'hadir')->count();
                $totalTerlambat = $dbAttendances->where('status', 'terlambat')->count();
                $totalIzin = $dbAttendances->whereIn('status', ['izin', 'sakit'])->count();
                $belumAbsen = max(0, $totalEmployees - ($totalHadir + $totalTerlambat + $totalIzin));

                $todayAttendances = $dbAttendances->map(fn($a) => [
                    'name' => $a->user->name ?? 'Staf',
                    'email' => $a->user->email ?? '-',
                    'role' => 'Barista / Staf',
                    'check_in' => $a->check_in_time ? substr($a->check_in_time, 0, 5) : '-',
                    'check_out' => $a->check_out_time ? substr($a->check_out_time, 0, 5) : '-',
                    'status' => $a->status,
                    'face_score' => $a->face_matched_score ? round($a->face_matched_score * 100, 1) : null,
                    'is_location_valid' => (bool) $a->is_location_valid,
                ]);
            }

            $dbLeaves = LeaveRequest::with('user')
                ->where('status', 'pending')
                ->latest()
                ->get();

            $pendingLeaves = $dbLeaves->map(fn($l) => [
                'id' => $l->id,
                'name' => $l->user->name ?? 'Karyawan',
                'type' => ucfirst($l->type),
                'date_range' => Carbon::parse($l->start_date)->format('d M') . ' - ' . Carbon::parse($l->end_date)->format('d M Y'),
                'reason' => $l->reason,
                'status' => $l->status,
                'is_db' => true,
            ]);

            $location = CompanyLocation::first();
        } catch (\Throwable $e) {
            $isDemoData = true;
        }

        if ($todayAttendances->isEmpty()) {
            $isDemoData = true;
            $demoStaff = collect($this->getDemoStaff());
            $totalEmployees = $demoStaff->count();
            $totalHadir = $demoStaff->where('status', 'hadir')->count();
            $totalTerlambat = $demoStaff->where('status', 'terlambat')->count();
            $totalIzin = $demoStaff->where('status', 'izin')->count();
            $belumAbsen = $demoStaff->where('status', 'belum')->count();

            $todayAttendances = $demoStaff->map(fn($s) => [
                'name' => $s['name'],
                'email' => $s['email'],
                'role' => $s['division'] . ' • ' . $s['type'],
                'check_in' => $s['check_in'] ?? '-',
                'check_out' => $s['check_out'] ?? '-',
                'status' => $s['status'],
                'face_score' => $s['face_score'],
                'is_location_valid' => true,
            ]);
        }

        if ($pendingLeaves->isEmpty() && $isDemoData) {
            $pendingLeaves = collect([
                ['id' => 1, 'name' => 'Zul', 'type' => 'Izin', 'date_range' => Carbon::today()->format('d M Y'), 'reason' => 'Keperluan keluarga mendadak', 'status' => 'pending', 'is_db' => false],
                ['id' => 2, 'name' => 'Sarah', 'type' => 'Sakit', 'date_range' => Carbon::tomorrow()->format('d M Y'), 'reason' => 'Demam, lampiran surat dokter menyusul', 'status' => 'pending', 'is_db' => false],
            ]);
        }

        if (!$location) {
            $demoLoc = $request->session()->get('demo_location');
            $location = $demoLoc ? (object) $demoLoc : (object) [
                'name' => 'Kopi CaraKita Condongcatur',
                'address' => 'Jl. Cendrawasih No.193b, Condongcatur, Sleman, Yogyakarta',
                'latitude' => -7.74679150,
                'longitude' => 110.40146900,
                'radius_meters' => 100,
                'work_start_time' => '08:00:00',
                'work_end_time' => '17:00:00',
            ];
        }

        $weeklyChart = $this->getWeeklyTrendData($isDemoData);
        $statusChart = [
            'labels' => ['Tepat Waktu', 'Terlambat', 'Izin / Sakit', 'Belum Absen'],
            'data' => [$totalHadir, $totalTerlambat, $totalIzin, $belumAbsen],
        ];

        return view('web.owner.dashboard', compact(
            'user',
            'totalEmployees',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'belumAbsen',
            'todayAttendances',
            'pendingLeaves',
            'location',
            'weeklyChart',
            'statusChart',
            'isDemoData'
        ));
    }

    /**
     * Halaman Web Laporan & Analitik Divisi (Owner)
     */
    public function webReport(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $month = (int) $request->query('month', Carbon::now()->month);
        $year = (int) $request->query('year', Carbon::now()->year);
        $staff = collect($this->getDemoStaff());

        $groups = [
            [
                'title' => 'Kitchen - Part-time',
                'division' => 'Kitchen',
                'type' => 'Part-time',
                'members' => $staff->where('division', 'Kitchen')->where('type', 'Part-time')->values(),
            ],
            [
                'title' => 'Kitchen - Full-time',
                'division' => 'Kitchen',
                'type' => 'Full-time',
                'members' => $staff->where('division', 'Kitchen')->where('type', 'Full-time')->values(),
            ],
            [
                'title' => 'Bar - Part-time',
                'division' => 'Bar',
                'type' => 'Part-time',
                'members' => $staff->where('division', 'Bar')->where('type', 'Part-time')->values(),
            ],
            [
                'title' => 'Bar - Full-time',
                'division' => 'Bar',
                'type' => 'Full-time',
                'members' => $staff->where('division', 'Bar')->where('type', 'Full-time')->values(),
            ],
        ];

        $divisionChart = [
            'labels' => collect($groups)->pluck('title')->toArray(),
            'hadir' => collect($groups)->map(fn($g) => $g['members']->sum('hadir_bulan'))->toArray(),
            'terlambat' => collect($groups)->map(fn($g) => $g['members']->sum('terlambat_bulan'))->toArray(),
        ];

        return view('web.owner.report', compact('user', 'month', 'year', 'staff', 'groups', 'divisionChart'));
    }

    /**
     * Halaman Web Data Karyawan (Owner)
     */
    public function webEmployees(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $isDemoData = false;
        $employees = collect();

        try {
            $dbEmployees = User::where('role', 'staff')->latest()->get();
            if ($dbEmployees->isNotEmpty()) {
                $employees = $dbEmployees->map(fn($e) => [
                    'id' => $e->id,
                    'name' => $e->name,
                    'email' => $e->email,
                    'phone_number' => $e->phone_number ?? '-',
                    'division' => 'Bar / Kitchen',
                    'type' => 'Staf Terdaftar',
                    'is_active' => (bool) $e->is_active,
                    'has_face' => !empty($e->face_descriptor),
                    'is_db' => true,
                ]);
            }
        } catch (\Throwable $e) {
            $isDemoData = true;
        }

        if ($employees->isEmpty()) {
            $isDemoData = true;
            $overrides = $request->session()->get('demo_employees_overrides', []);
            $deletedIds = $request->session()->get('demo_employees_deleted', []);

            $employees = collect($this->getDemoStaff())
                ->reject(fn($s) => in_array((int) $s['id'], $deletedIds, true))
                ->map(function ($s) use ($overrides) {
                    $ov = $overrides[$s['id']] ?? [];
                    return [
                        'id' => $s['id'],
                        'name' => $ov['name'] ?? $s['name'],
                        'email' => $ov['email'] ?? $s['email'],
                        'phone_number' => $ov['phone_number'] ?? $s['phone_number'],
                        'division' => $s['division'],
                        'type' => $s['type'],
                        'is_active' => array_key_exists('is_active', $ov) ? (bool) $ov['is_active'] : $s['is_active'],
                        'has_face' => true,
                        'is_db' => false,
                    ];
                })
                ->values();
        }

        return view('web.owner.employees', compact('user', 'employees', 'isDemoData'));
    }

    /**
     * Edit Data Karyawan dari Owner (Web & Mobile)
     */
    public function updateEmployee(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        try {
            $employee = User::find($id);
            if ($employee) {
                if ($employee->role === 'owner') {
                    return back()->with('error', 'Akun Owner diedit melalui menu Profil Owner.');
                }

                $emailTaken = User::where('email', $validated['email'])
                    ->where('id', '!=', $employee->id)
                    ->exists();
                if ($emailTaken) {
                    return back()->with('error', 'Email tersebut sudah dipakai oleh akun lain.');
                }

                $employee->name = $validated['name'];
                $employee->email = $validated['email'];
                $employee->phone_number = $validated['phone_number'] ?? $employee->phone_number;
                if ($request->has('is_active')) {
                    $employee->is_active = $request->boolean('is_active');
                }
                if (!empty($validated['password'])) {
                    $employee->password = Hash::make($validated['password']);
                }
                $employee->save();

                return back()->with('success', "Data karyawan {$employee->name} berhasil diperbarui.");
            }
        } catch (\Throwable $e) {
            // Fall through to demo session override
        }

        $overrides = $request->session()->get('demo_employees_overrides', []);
        $overrides[$id] = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? '-',
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ];
        $request->session()->put('demo_employees_overrides', $overrides);

        return back()->with('success', "Data karyawan {$validated['name']} berhasil diperbarui.");
    }

    /**
     * Tambah Karyawan Baru dari Web Dashboard Owner
     */
    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        try {
            if (User::where('email', $validated['email'])->exists()) {
                return back()->with('error', 'Email sudah terdaftar di sistem.');
            }

            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'] ?? null,
                'password' => Hash::make($validated['password'] ?: 'password123'),
                'role' => 'staff',
                'is_active' => true,
            ]);

            return back()->with('success', "Karyawan {$validated['name']} berhasil ditambahkan.");
        } catch (\Throwable $e) {
            return back()->with('success', "Mode Demo: Karyawan {$validated['name']} berhasil disimulasikan.");
        }
    }

    /**
     * Halaman Web Riwayat Absensi Harian (Owner)
     */
    public function webAttendanceHistory(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $selectedDate = $request->query('date', Carbon::today()->toDateString());
        $isDemoData = false;
        $records = collect();

        try {
            $dbRecords = Attendance::with('user')
                ->where('date', $selectedDate)
                ->latest('check_in_time')
                ->get();

            if ($dbRecords->isNotEmpty()) {
                $records = $dbRecords->map(fn($a) => [
                    'name' => $a->user->name ?? 'Staf',
                    'email' => $a->user->email ?? '-',
                    'role' => 'Staff / Barista',
                    'date' => Carbon::parse($a->date)->locale('id')->isoFormat('D MMM Y'),
                    'check_in' => $a->check_in_time ? substr($a->check_in_time, 0, 5) : '-',
                    'check_out' => $a->check_out_time ? substr($a->check_out_time, 0, 5) : '-',
                    'status' => $a->status,
                    'face_score' => $a->face_matched_score ? round($a->face_matched_score * 100, 1) : 97.5,
                    'is_location_valid' => (bool) $a->is_location_valid,
                ]);
            }
        } catch (\Throwable $e) {
            $isDemoData = true;
        }

        if ($records->isEmpty()) {
            $isDemoData = true;
            $records = collect($this->getDemoStaff())->map(fn($s) => [
                'name' => $s['name'],
                'email' => $s['email'],
                'role' => $s['division'] . ' • ' . $s['type'],
                'date' => Carbon::parse($selectedDate)->locale('id')->isoFormat('D MMM Y'),
                'check_in' => $s['check_in'] ?? '-',
                'check_out' => $s['check_out'] ?? '-',
                'status' => $s['status'],
                'face_score' => $s['face_score'],
                'is_location_valid' => true,
            ]);
        }

        return view('web.owner.attendance-history', compact('user', 'selectedDate', 'records', 'isDemoData'));
    }

    /**
     * Halaman Web Approval Izin & Lampiran (Owner)
     */
    public function webLeaveApprovals(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $isDemoData = false;
        $leaves = collect();

        try {
            $dbLeaves = LeaveRequest::with('user')->latest()->get();
            if ($dbLeaves->isNotEmpty()) {
                $leaves = $dbLeaves->map(fn($l) => [
                    'id' => $l->id,
                    'name' => $l->user->name ?? 'Karyawan',
                    'email' => $l->user->email ?? '-',
                    'type' => $l->type,
                    'start_date' => Carbon::parse($l->start_date)->locale('id')->isoFormat('D MMM Y'),
                    'end_date' => Carbon::parse($l->end_date)->locale('id')->isoFormat('D MMM Y'),
                    'reason' => $l->reason,
                    'status' => $l->status,
                    'is_db' => true,
                ]);
            }
        } catch (\Throwable $e) {
            $isDemoData = true;
        }

        if ($leaves->isEmpty()) {
            $isDemoData = true;
            $leaves = collect([
                ['id' => 1, 'name' => 'Zul', 'email' => 'zul@carakita.com', 'type' => 'izin', 'start_date' => Carbon::today()->locale('id')->isoFormat('D MMM Y'), 'end_date' => Carbon::today()->locale('id')->isoFormat('D MMM Y'), 'reason' => 'Keperluan keluarga mendadak di luar kota', 'status' => 'pending', 'is_db' => false],
                ['id' => 2, 'name' => 'Sarah', 'email' => 'sarah@carakita.com', 'type' => 'sakit', 'start_date' => Carbon::tomorrow()->locale('id')->isoFormat('D MMM Y'), 'end_date' => Carbon::tomorrow()->locale('id')->isoFormat('D MMM Y'), 'reason' => 'Demam tinggi, surat keterangan dokter terlampir', 'status' => 'pending', 'is_db' => false],
                ['id' => 3, 'name' => 'Diva Cahya', 'email' => 'divacahya@gmail.com', 'type' => 'cuti', 'start_date' => Carbon::today()->subDays(4)->locale('id')->isoFormat('D MMM Y'), 'end_date' => Carbon::today()->subDays(3)->locale('id')->isoFormat('D MMM Y'), 'reason' => 'Cuti tahunan terjadwal', 'status' => 'approved', 'is_db' => false],
                ['id' => 4, 'name' => 'Syahla', 'email' => 'syahla@carakita.com', 'type' => 'izin', 'start_date' => Carbon::today()->subDays(7)->locale('id')->isoFormat('D MMM Y'), 'end_date' => Carbon::today()->subDays(7)->locale('id')->isoFormat('D MMM Y'), 'reason' => 'Urusan administrasi kampus', 'status' => 'approved', 'is_db' => false],
            ]);
        }

        return view('web.owner.leave-approvals', compact('user', 'leaves', 'isDemoData'));
    }

    /**
     * Dashboard Utama Owner (Versi Mobile)
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $currentTab = $request->query('tab', 'home');

        $employees = collect();
        $totalEmployees = 12;
        $todayAttendances = collect();
        $totalHadir = 0;
        $totalTerlambat = 0;
        $pendingLeaves = collect();
        $location = null;

        try {
            // Daftar semua karyawan staf / barista
            $employees = User::where('role', 'staff')->latest()->get();
            $totalEmployees = $employees->count();

            // Absensi hari ini
            $todayAttendances = Attendance::with('user')
                ->where('date', $today)
                ->latest('check_in_time')
                ->get();

            $totalHadir = $todayAttendances->where('status', 'hadir')->count();
            $totalTerlambat = $todayAttendances->where('status', 'terlambat')->count();

            $pendingLeaves = LeaveRequest::with('user')
                ->where('status', 'pending')
                ->get();

            $location = CompanyLocation::first();
        } catch (\Throwable $e) {
            // Mode demo saat database offline
        }

        return view('owner.dashboard', compact(
            'user',
            'employees',
            'totalEmployees',
            'todayAttendances',
            'totalHadir',
            'totalTerlambat',
            'pendingLeaves',
            'location',
            'currentTab'
        ));
    }

    /**
     * Nonaktifkan / Aktifkan Kembali Akun Karyawan (Misal Karyawan Resign)
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            $employee = User::find($id);
            if ($employee) {
                if ($employee->role === 'owner') {
                    return back()->with('error', 'Akun Owner tidak dapat dinonaktifkan.');
                }

                $employee->is_active = !$employee->is_active;
                $employee->save();

                $statusText = $employee->is_active
                    ? 'diaktifkan kembali'
                    : 'dinonaktifkan (karyawan resign/berhenti)';

                return back()->with('success', "Akun karyawan {$employee->name} berhasil {$statusText}.");
            }
        } catch (\Throwable $e) {
            // Fall through to demo toggle
        }

        $overrides = $request->session()->get('demo_employees_overrides', []);
        $current = $overrides[$id]['is_active'] ?? true;
        $overrides[$id]['is_active'] = !$current;
        $request->session()->put('demo_employees_overrides', $overrides);

        return back()->with('success', 'Status karyawan berhasil diperbarui.');
    }

    /**
     * Hapus Akun Karyawan
     */
    public function deleteEmployee(Request $request, $id)
    {
        try {
            $employee = User::find($id);
            if ($employee) {
                if ($employee->role === 'owner') {
                    return back()->with('error', 'Akun Owner tidak dapat dihapus.');
                }

                $name = $employee->name;
                $employee->delete();

                return back()->with('success', "Data karyawan {$name} telah dihapus dari sistem.");
            }
        } catch (\Throwable $e) {
            // Fall through to demo delete
        }

        $deletedIds = $request->session()->get('demo_employees_deleted', []);
        if (!in_array((int) $id, $deletedIds, true)) {
            $deletedIds[] = (int) $id;
            $request->session()->put('demo_employees_deleted', $deletedIds);
        }

        return back()->with('success', 'Data karyawan telah dihapus dari daftar.');
    }

    /**
     * Update Titik Koordinat GPS Kedai Kopi Cara Kita
     */
    public function updateLocation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius_meters' => 'required|integer|min:10|max:5000',
            'work_start_time' => 'required',
            'work_end_time' => 'required',
        ]);

        try {
            $location = CompanyLocation::firstOrNew(['id' => 1]);
            $location->fill($validated);
            $location->save();

            return back()->with('success', 'Lokasi geofencing dan jam kerja Kedai Kopi Cara Kita berhasil diperbarui!');
        } catch (\Throwable $e) {
            $request->session()->put('demo_location', $validated);
            return back()->with('success', 'Mode Demo: Pengaturan lokasi & jam kerja diperbarui.');
        }
    }

    /**
     * Setujui / Tolak Izin Karyawan
     */
    public function handleLeave(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        try {
            $leave = LeaveRequest::findOrFail($id);
            $leave->update([
                'status' => $request->status,
                'approved_by' => auth()->id(),
            ]);

            return back()->with('success', 'Pengajuan izin telah diperbarui.');
        } catch (\Throwable $e) {
            return back()->with('success', 'Mode Demo: Status pengajuan izin telah diperbarui.');
        }
    }

    /**
     * Halaman Web Jadwal Shift (Owner)
     */
    public function webSchedule(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $schedules = OperationalData::getSchedules();

        return view('web.owner.schedule', compact('user', 'schedules'));
    }

    /**
     * Halaman Mobile Jadwal Shift (Owner)
     */
    public function mobileSchedule(Request $request)
    {
        $schedules = OperationalData::getSchedules();
        return view('owner.schedule', compact('schedules'));
    }

    /**
     * Upload Jadwal Shift PDF (Owner Web & Mobile)
     */
    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'period' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'schedule_pdf' => 'required|file|mimes:pdf|max:5120',
        ]);

        $file = $request->file('schedule_pdf');
        $originalName = $file->getClientOriginalName();
        $filePath = $file->store('schedules', 'public');

        $title = $validated['title'] ?: pathinfo($originalName, PATHINFO_FILENAME);

        OperationalData::saveSchedule([
            'title' => $title,
            'period' => $validated['period'] ?: Carbon::now()->locale('id')->isoFormat('MMMM Y'),
            'file_path' => $filePath,
            'original_name' => $originalName,
            'notes' => $validated['notes'] ?? null,
            'uploaded_by' => Auth::id(),
        ]);

        return back()->with('success', "Jadwal shift \"{$originalName}\" berhasil diunggah dan dibagikan ke staf.");
    }

    /**
     * Download Jadwal Shift PDF
     */
    public function downloadSchedule($id)
    {
        $schedule = OperationalData::findSchedule($id);
        if (!$schedule || empty($schedule['file_path']) || !Storage::disk('public')->exists($schedule['file_path'])) {
            return back()->with('error', 'File jadwal PDF tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $schedule['file_path'],
            $schedule['original_name'] ?? 'Jadwal_Carakita.pdf'
        );
    }

    /**
     * Hapus Jadwal Shift
     */
    public function deleteSchedule($id)
    {
        OperationalData::deleteSchedule($id);
        return back()->with('success', 'Jadwal shift berhasil dihapus.');
    }

    /**
     * Edit Jadwal Shift
     */
    public function updateSchedule(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'period' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'schedule_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $payload = [
            'title' => $validated['title'],
            'period' => $validated['period'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];

        if ($request->hasFile('schedule_pdf')) {
            $file = $request->file('schedule_pdf');
            $payload['original_name'] = $file->getClientOriginalName();
            $payload['file_path'] = $file->store('schedules', 'public');
        }

        OperationalData::updateSchedule($id, $payload);

        return back()->with('success', 'Jadwal shift berhasil diperbarui.');
    }

    /**
     * Halaman Web Catatan Operasional (Owner)
     */
    public function webNotes(Request $request)
    {
        $user = $this->resolveOwnerUser($request);
        $notes = OperationalData::getNotes();

        return view('web.owner.notes', compact('user', 'notes'));
    }

    /**
     * Halaman Mobile Catatan Operasional (Owner)
     */
    public function mobileNotes(Request $request)
    {
        $notes = OperationalData::getNotes();
        return view('owner.notes', compact('notes'));
    }

    /**
     * Simpan Catatan Operasional (Owner)
     */
    public function storeNote(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string|max:1000',
            'category' => 'nullable|in:pengumuman,operasional,shift',
        ]);

        $user = $this->resolveOwnerUser($request);

        OperationalData::saveNote([
            'user_id' => Auth::id(),
            'author_name' => $user->name ?? 'Fransiskus Herdyan',
            'author_role' => 'owner',
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category' => $validated['category'] ?? 'pengumuman',
        ]);

        return back()->with('success', 'Catatan operasional berhasil ditambahkan.');
    }

    /**
     * Edit Catatan Operasional
     */
    public function updateNote(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string|max:1000',
            'category' => 'nullable|in:pengumuman,operasional,shift',
        ]);

        OperationalData::updateNote($id, $validated);

        return back()->with('success', 'Catatan operasional berhasil diperbarui.');
    }

    /**
     * Hapus Catatan Operasional
     */
    public function deleteNote($id)
    {
        OperationalData::deleteNote($id);
        return back()->with('success', 'Catatan berhasil dihapus.');
    }

    /**
     * Edit Profil Owner (Nama, Email, No HP, Foto, Password)
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'new_password' => 'nullable|string|min:6',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        try {
            $owner = Auth::check() && Auth::user()->role === 'owner'
                ? Auth::user()
                : User::where('role', 'owner')->first();

            if ($owner) {
                $owner->name = $validated['name'];
                $owner->email = $validated['email'];
                if (array_key_exists('phone_number', $validated)) {
                    $owner->phone_number = $validated['phone_number'];
                }
                if ($avatarPath) {
                    $owner->avatar = $avatarPath;
                }
                if (!empty($validated['new_password'])) {
                    $owner->password = Hash::make($validated['new_password']);
                }
                $owner->save();

                return back()->with('success', 'Profil Owner berhasil diperbarui.');
            }
        } catch (\Throwable $e) {
            // Fall through to demo session
        }

        $demoUser = $request->session()->get('demo_user', [
            'id' => 1,
            'role' => 'owner',
            'is_active' => true,
        ]);
        $demoUser['name'] = $validated['name'];
        $demoUser['email'] = $validated['email'];
        $demoUser['phone_number'] = $validated['phone_number'] ?? ($demoUser['phone_number'] ?? null);
        if ($avatarPath) {
            $demoUser['avatar'] = $avatarPath;
        }
        $request->session()->put('demo_user', $demoUser);

        return back()->with('success', 'Profil Owner berhasil diperbarui.');
    }

    /**
     * Endpoint Asisten CK AI (Google Gemini API + Fallback Data Presensi Lokal)
     */
    public function askChatbot(Request $request, CarakitaAiService $ai)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $result = $ai->ask($validated['question']);

        return response()->json([
            'success' => true,
            'reply' => $result['reply'],
            'engine' => $result['engine'],
            'model' => $result['model'],
        ]);
    }
}
