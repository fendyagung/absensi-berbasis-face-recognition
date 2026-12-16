<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\CompanyLocation;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class CarakitaAiService
{
    /**
     * Jawab pertanyaan Owner menggunakan Google Gemini API jika GEMINI_API_KEY tersedia,
     * atau fallback otomatis ke Smart Local Query berbasis data presensi kedai.
     */
    public function ask(string $question): array
    {
        $context = $this->buildContextSnapshot();
        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (!empty($apiKey)) {
            $geminiReply = $this->callGemini($question, $context, $apiKey, $model);
            if ($geminiReply !== null) {
                return [
                    'reply' => $geminiReply,
                    'engine' => 'gemini',
                    'model' => $model,
                ];
            }
        }

        return [
            'reply' => $this->answerLocally($question, $context),
            'engine' => 'local',
            'model' => 'CK Smart Assistant',
        ];
    }

    /**
     * Panggil Google Gemini REST API generateContent
     */
    private function callGemini(string $question, array $context, string $apiKey, string $model): ?string
    {
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $systemPrompt = implode("\n", [
            'Kamu adalah CK AI, asisten cerdas untuk Owner Kedai Kopi CaraKita (Condongcatur, Sleman, Yogyakarta).',
            'Jawab pertanyaan Owner secara ringkas, sopan, dan akurat dalam Bahasa Indonesia berdasarkan DATA PRESENSI berikut.',
            'Jangan mengarang data karyawan di luar JSON yang diberikan.',
            'Gunakan format teks rapi (poin singkat bila perlu).',
        ]);

        $userMessage = "DATA PRESENSI KEDAI:\n"
            . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
            . "\n\nPERTANYAAN OWNER:\n"
            . $question;

        try {
            $response = Http::timeout(12)->post($endpoint, [
                'system_instruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $userMessage]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 500,
                ],
            ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            }
        } catch (\Throwable $e) {
            // Jatuh ke local fallback jika koneksi/API bermasalah
        }

        return null;
    }

    /**
     * Kumpulkan ringkasan data presensi dari DB (atau fallback demo saat DB offline)
     */
    public function buildContextSnapshot(): array
    {
        $today = Carbon::today()->toDateString();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        try {
            $staffUsers = User::where('role', 'staff')->where('is_active', true)->get();
            if ($staffUsers->isNotEmpty()) {
                $todayAtt = Attendance::where('date', $today)->get()->keyBy('user_id');
                $monthAtt = Attendance::whereBetween('date', [$monthStart, $monthEnd])->get()->groupBy('user_id');

                $staffList = $staffUsers->map(function ($emp) use ($todayAtt, $monthAtt) {
                    $todayRec = $todayAtt->get($emp->id);
                    $empMonth = $monthAtt->get($emp->id, collect());

                    return [
                        'name' => $emp->name,
                        'email' => $emp->email,
                        'today_status' => $todayRec->status ?? 'belum_absen',
                        'today_check_in' => $todayRec?->check_in_time ? substr($todayRec->check_in_time, 0, 5) : '-',
                        'month_hadir' => $empMonth->where('status', 'hadir')->count(),
                        'month_terlambat' => $empMonth->where('status', 'terlambat')->count(),
                        'month_izin' => $empMonth->whereIn('status', ['izin', 'sakit'])->count(),
                    ];
                })->values()->all();

                $pendingLeaves = LeaveRequest::with('user')
                    ->where('status', 'pending')
                    ->get()
                    ->map(fn($l) => [
                        'name' => $l->user->name ?? 'Karyawan',
                        'type' => $l->type,
                        'dates' => Carbon::parse($l->start_date)->format('d M') . ' - ' . Carbon::parse($l->end_date)->format('d M Y'),
                        'reason' => $l->reason,
                    ])->values()->all();

                $loc = CompanyLocation::first();

                return $this->formatSnapshot($staffList, $pendingLeaves, $loc, true);
            }
        } catch (\Throwable $e) {
            // Fallback ke data demo saat DB offline
        }

        $demoStaff = [
            ['name' => 'Bimbi', 'email' => 'bimbi@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:54', 'month_hadir' => 16, 'month_terlambat' => 2, 'month_izin' => 0],
            ['name' => 'Angga', 'email' => 'angga@carakita.com', 'today_status' => 'terlambat', 'today_check_in' => '08:11', 'month_hadir' => 15, 'month_terlambat' => 3, 'month_izin' => 0],
            ['name' => 'Oca', 'email' => 'oca@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:49', 'month_hadir' => 19, 'month_terlambat' => 1, 'month_izin' => 0],
            ['name' => 'Lala', 'email' => 'lala@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:57', 'month_hadir' => 17, 'month_terlambat' => 2, 'month_izin' => 0],
            ['name' => 'Renja', 'email' => 'renja@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:45', 'month_hadir' => 22, 'month_terlambat' => 1, 'month_izin' => 0],
            ['name' => 'Diva Cahya', 'email' => 'staff@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:52', 'month_hadir' => 23, 'month_terlambat' => 0, 'month_izin' => 0],
            ['name' => 'Sarah', 'email' => 'sarah@carakita.com', 'today_status' => 'terlambat', 'today_check_in' => '08:14', 'month_hadir' => 16, 'month_terlambat' => 4, 'month_izin' => 0],
            ['name' => 'Awa', 'email' => 'awa@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:50', 'month_hadir' => 18, 'month_terlambat' => 1, 'month_izin' => 0],
            ['name' => 'Zul', 'email' => 'zul@carakita.com', 'today_status' => 'izin', 'today_check_in' => '-', 'month_hadir' => 15, 'month_terlambat' => 2, 'month_izin' => 1],
            ['name' => 'Zaim', 'email' => 'zaim@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:58', 'month_hadir' => 17, 'month_terlambat' => 1, 'month_izin' => 0],
            ['name' => 'Syahla', 'email' => 'syahla@carakita.com', 'today_status' => 'hadir', 'today_check_in' => '07:51', 'month_hadir' => 21, 'month_terlambat' => 2, 'month_izin' => 0],
            ['name' => 'Gigih', 'email' => 'gigih@carakita.com', 'today_status' => 'belum_absen', 'today_check_in' => '-', 'month_hadir' => 20, 'month_terlambat' => 3, 'month_izin' => 0],
        ];

        $demoLeaves = [
            ['name' => 'Zul', 'type' => 'izin', 'dates' => Carbon::today()->format('d M Y'), 'reason' => 'Keperluan keluarga mendadak'],
            ['name' => 'Sarah', 'type' => 'sakit', 'dates' => Carbon::tomorrow()->format('d M Y'), 'reason' => 'Demam, lampiran surat dokter menyusul'],
        ];

        return $this->formatSnapshot($demoStaff, $demoLeaves, null, false);
    }

    private function formatSnapshot(array $staffList, array $pendingLeaves, ?object $loc, bool $isLive): array
    {
        $collection = collect($staffList);

        return [
            'source' => $isLive ? 'live_database' : 'demo_simulation',
            'date' => Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y'),
            'summary_today' => [
                'total_staff' => $collection->count(),
                'hadir_tepat_waktu' => $collection->where('today_status', 'hadir')->count(),
                'terlambat' => $collection->where('today_status', 'terlambat')->count(),
                'izin_sakit' => $collection->filter(fn($s) => in_array($s['today_status'], ['izin', 'sakit'], true))->count(),
                'belum_absen' => $collection->where('today_status', 'belum_absen')->count(),
            ],
            'location' => [
                'name' => $loc->name ?? 'Kopi CaraKita Condongcatur',
                'radius_meters' => $loc->radius_meters ?? 100,
                'work_start' => substr($loc->work_start_time ?? '08:00:00', 0, 5),
                'work_end' => substr($loc->work_end_time ?? '17:00:00', 0, 5),
            ],
            'pending_leaves' => $pendingLeaves,
            'staff' => $staffList,
        ];
    }

    /**
     * Mesin penjawab lokal berbasis data real/demo saat Gemini API key belum dipasang
     */
    private function answerLocally(string $question, array $context): string
    {
        $q = mb_strtolower(trim($question));
        $staff = collect($context['staff']);
        $today = $context['summary_today'];

        // 1. Cek apakah pertanyaan menyebut nama karyawan tertentu
        $matched = $staff->first(function ($item) use ($q) {
            $firstWord = mb_strtolower(explode(' ', $item['name'])[0]);
            return str_contains($q, mb_strtolower($item['name'])) || (strlen($firstWord) >= 3 && str_contains($q, $firstWord));
        });

        if ($matched) {
            $statusLabel = match ($matched['today_status']) {
                'hadir' => 'Hadir Tepat Waktu (Masuk ' . $matched['today_check_in'] . ' WIB)',
                'terlambat' => 'Terlambat (Masuk ' . $matched['today_check_in'] . ' WIB)',
                'izin', 'sakit' => ucfirst($matched['today_status']),
                default => 'Belum melakukan presensi hari ini',
            };
            $totalBulan = $matched['month_hadir'] + $matched['month_terlambat'];

            return "Rekap Presensi {$matched['name']}:\n"
                . "• Status Hari Ini: {$statusLabel}\n"
                . "• Kehadiran Bulan Ini: {$totalBulan} hari ({$matched['month_hadir']} tepat waktu, {$matched['month_terlambat']} terlambat, {$matched['month_izin']} izin).";
        }

        // 2. Cek pertanyaan tentang keterlambatan
        if (str_contains($q, 'telat') || str_contains($q, 'terlambat')) {
            $lateToday = $staff->where('today_status', 'terlambat');
            $topLate = $staff->sortByDesc('month_terlambat')->take(3);

            $todayText = $lateToday->isEmpty()
                ? 'Tidak ada staf yang terlambat hari ini.'
                : 'Terlambat hari ini: ' . $lateToday->map(fn($s) => "{$s['name']} ({$s['today_check_in']} WIB)")->implode(', ') . '.';

            $monthText = $topLate->map(fn($s) => "{$s['name']} ({$s['month_terlambat']}x)")->implode(', ');

            return "Ringkasan Keterlambatan:\n• {$todayText}\n• Keterlambatan terbanyak bulan ini: {$monthText}.";
        }

        // 3. Cek pengajuan izin / cuti / sakit
        if (str_contains($q, 'izin') || str_contains($q, 'cuti') || str_contains($q, 'sakit') || str_contains($q, 'approval')) {
            $leaves = collect($context['pending_leaves']);
            if ($leaves->isEmpty()) {
                return 'Saat ini tidak ada pengajuan izin/cuti yang menunggu persetujuan Owner.';
            }

            $lines = $leaves->map(fn($l) => "• {$l['name']} ({$l['type']}, {$l['dates']}): {$l['reason']}")->implode("\n");
            return "Ada {$leaves->count()} pengajuan menunggu approval:\n{$lines}\nSilakan tinjau melalui menu Approval Izin.";
        }

        // 4. Cek ekspor / PDF / CSV / payroll
        if (str_contains($q, 'pdf') || str_contains($q, 'excel') || str_contains($q, 'csv') || str_contains($q, 'ekspor') || str_contains($q, 'export') || str_contains($q, 'gaji') || str_contains($q, 'payroll')) {
            $targetPenuh = $staff->filter(fn($s) => ($s['month_hadir'] + $s['month_terlambat']) >= 20)->count();
            return "Rekap Payroll & Ekspor Laporan:\n"
                . "• Dari {$today['total_staff']} staf, {$targetPenuh} staf sudah memenuhi target penuh (≥ 20 hari).\n"
                . "• Gunakan menu Dashboard Finance atau tombol Download Excel/CSV (/finance/export) untuk mengunduh laporan resmi.";
        }

        // 5. Cek lokasi / geofencing / jam kerja
        if (str_contains($q, 'lokasi') || str_contains($q, 'gps') || str_contains($q, 'radius') || str_contains($q, 'jam')) {
            $loc = $context['location'];
            return "Pengaturan Kedai {$loc['name']}:\n"
                . "• Radius Geofencing: {$loc['radius_meters']} meter\n"
                . "• Jam Kerja: {$loc['work_start']} - {$loc['work_end']} WIB.";
        }

        // 6. Default: Ringkasan presensi hari ini
        $belumList = $staff->where('today_status', 'belum_absen')->pluck('name')->implode(', ');
        $belumNote = $belumList ? " ({$belumList})" : '';

        return "Ringkasan Kedai Hari Ini ({$context['date']}):\n"
            . "• Total Staf Aktif: {$today['total_staff']} orang\n"
            . "• Hadir Tepat Waktu: {$today['hadir_tepat_waktu']} orang\n"
            . "• Terlambat: {$today['terlambat']} orang\n"
            . "• Izin / Sakit: {$today['izin_sakit']} orang\n"
            . "• Belum Absen: {$today['belum_absen']} orang{$belumNote}\n"
            . "• Pengajuan Izin Pending: " . count($context['pending_leaves']) . " pengajuan.";
    }
}
