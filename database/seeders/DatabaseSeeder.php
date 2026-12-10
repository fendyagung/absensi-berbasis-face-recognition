<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\CompanyLocation;
use App\Models\LeaveRequest;
use App\Models\Note;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password123');

        // 1. Lokasi Kedai Kopi Cara Kita (Condongcatur, Sleman, Yogyakarta)
        CompanyLocation::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Kopi CaraKita (Carakita) Condongcatur',
                'address' => 'Jl. Cendrawasih No.193b, Sanggrahan, Condongcatur, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55283',
                'latitude' => -7.74679150,
                'longitude' => 110.40146900,
                'radius_meters' => 100,
                'work_start_time' => '08:00:00',
                'work_end_time' => '17:00:00',
            ]
        );

        // 2. Akun Owner
        $owner = User::updateOrCreate(
            ['email' => 'owner@carakita.com'],
            [
                'name' => 'Fransiskus Herdyan',
                'role' => 'owner',
                'phone_number' => '081234567890',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );

        // 3. Akun Finance
        User::updateOrCreate(
            ['email' => 'finance@carakita.com'],
            [
                'name' => 'Finance Carakita',
                'role' => 'finance',
                'phone_number' => '081234567891',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );

        // 4. 12 Akun Staff (Kitchen & Bar)
        $staffDefinitions = [
            ['email' => 'staff@carakita.com', 'name' => 'Diva Cahya', 'phone' => '081234567892', 'profile' => 'fulltime_reliable'],
            ['email' => 'bimbi@carakita.com', 'name' => 'Bimbi', 'phone' => '081234560001', 'profile' => 'parttime_regular'],
            ['email' => 'angga@carakita.com', 'name' => 'Angga', 'phone' => '081234560002', 'profile' => 'parttime_late'],
            ['email' => 'oca@carakita.com', 'name' => 'Oca', 'phone' => '081234560003', 'profile' => 'parttime_reliable'],
            ['email' => 'lala@carakita.com', 'name' => 'Lala', 'phone' => '081234560004', 'profile' => 'parttime_regular'],
            ['email' => 'renja@carakita.com', 'name' => 'Renja', 'phone' => '081234560005', 'profile' => 'fulltime_reliable'],
            ['email' => 'sarah@carakita.com', 'name' => 'Sarah', 'phone' => '081234560007', 'profile' => 'parttime_late'],
            ['email' => 'awa@carakita.com', 'name' => 'Awa', 'phone' => '081234560008', 'profile' => 'parttime_reliable'],
            ['email' => 'zul@carakita.com', 'name' => 'Zul', 'phone' => '081234560009', 'profile' => 'parttime_leave'],
            ['email' => 'zaim@carakita.com', 'name' => 'Zaim', 'phone' => '081234560010', 'profile' => 'parttime_regular'],
            ['email' => 'syahla@carakita.com', 'name' => 'Syahla', 'phone' => '081234560011', 'profile' => 'fulltime_reliable'],
            ['email' => 'gigih@carakita.com', 'name' => 'Gigih', 'phone' => '081234560012', 'profile' => 'fulltime_late'],
        ];

        $staffUsers = [];
        foreach ($staffDefinitions as $def) {
            $staffUsers[$def['email']] = [
                'user' => User::updateOrCreate(
                    ['email' => $def['email']],
                    [
                        'name' => $def['name'],
                        'role' => 'staff',
                        'phone_number' => $def['phone'],
                        'password' => $defaultPassword,
                        'is_active' => true,
                    ]
                ),
                'profile' => $def['profile'],
            ];
        }

        // 5. Riwayat Presensi Bulan Berjalan + 14 Hari Terakhir (agar grafik & payroll langsung terisi)
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $seedStart = $monthStart->lt($today->copy()->subDays(13))
            ? $monthStart
            : $today->copy()->subDays(13);

        for ($date = $seedStart->copy(); $date->lte($today); $date->addDay()) {
            $isToday = $date->isSameDay($today);
            $dayNum = (int) $date->day;

            foreach ($staffUsers as $email => $item) {
                $emp = $item['user'];
                $profile = $item['profile'];

                // Biarkan Diva Cahya (akun demo utama) & Gigih belum absen hari ini agar bisa dites scan live
                if ($isToday && in_array($email, ['staff@carakita.com', 'gigih@carakita.com'], true)) {
                    continue;
                }

                // Part-time libur bergantian di hari tertentu
                if (str_starts_with($profile, 'parttime_') && !$isToday && (($dayNum + $emp->id) % 5 === 0)) {
                    continue;
                }

                if ($isToday && $email === 'zul@carakita.com') {
                    Attendance::updateOrCreate(
                        ['user_id' => $emp->id, 'date' => $date->toDateString()],
                        [
                            'check_in_time' => null,
                            'check_out_time' => null,
                            'status' => 'izin',
                            'face_matched_score' => null,
                            'is_location_valid' => true,
                            'notes' => 'Izin keperluan keluarga',
                        ]
                    );
                    continue;
                }

                $isLate = match ($profile) {
                    'parttime_late', 'fulltime_late' => (($dayNum + $emp->id) % 3 === 0) || ($isToday && $email === 'angga@carakita.com') || ($isToday && $email === 'sarah@carakita.com'),
                    'parttime_regular' => (($dayNum + $emp->id) % 6 === 0),
                    default => (($dayNum + $emp->id) % 9 === 0),
                };

                $checkInTime = $isLate
                    ? sprintf('08:%02d:00', 16 + (($emp->id + $dayNum) % 14))
                    : sprintf('07:%02d:00', 44 + (($emp->id + $dayNum) % 15));

                $checkOutTime = $isToday ? null : (str_starts_with($profile, 'fulltime_') ? '17:04:00' : '16:05:00');
                $faceScore = round(0.94 + ((($emp->id + $dayNum) % 5) * 0.01), 2);

                Attendance::updateOrCreate(
                    ['user_id' => $emp->id, 'date' => $date->toDateString()],
                    [
                        'check_in_time' => $checkInTime,
                        'check_out_time' => $checkOutTime,
                        'check_in_lat' => -7.74679150,
                        'check_in_lng' => 110.40146900,
                        'check_out_lat' => $checkOutTime ? -7.74679150 : null,
                        'check_out_lng' => $checkOutTime ? 110.40146900 : null,
                        'status' => $isLate ? 'terlambat' : 'hadir',
                        'face_matched_score' => $faceScore,
                        'is_location_valid' => true,
                        'notes' => 'Presensi terverifikasi Face Recognition & GPS',
                    ]
                );
            }
        }

        // 6. Contoh Pengajuan Izin & Cuti
        $leaveSeeds = [
            [
                'user_id' => $staffUsers['zul@carakita.com']['user']->id,
                'type' => 'izin',
                'start_date' => $today->toDateString(),
                'end_date' => $today->toDateString(),
                'reason' => 'Keperluan keluarga mendadak di luar kota',
                'status' => 'pending',
                'approved_by' => null,
            ],
            [
                'user_id' => $staffUsers['sarah@carakita.com']['user']->id,
                'type' => 'sakit',
                'start_date' => $today->copy()->addDay()->toDateString(),
                'end_date' => $today->copy()->addDay()->toDateString(),
                'reason' => 'Demam, lampiran surat keterangan dokter menyusul',
                'status' => 'pending',
                'approved_by' => null,
            ],
            [
                'user_id' => $staffUsers['staff@carakita.com']['user']->id,
                'type' => 'cuti',
                'start_date' => $today->copy()->subDays(5)->toDateString(),
                'end_date' => $today->copy()->subDays(4)->toDateString(),
                'reason' => 'Cuti tahunan terjadwal',
                'status' => 'approved',
                'approved_by' => $owner->id,
            ],
        ];

        foreach ($leaveSeeds as $seed) {
            LeaveRequest::firstOrCreate(
                [
                    'user_id' => $seed['user_id'],
                    'start_date' => $seed['start_date'],
                    'type' => $seed['type'],
                ],
                $seed
            );
        }

        // 7. Catatan Operasional Kedai
        if (class_exists(Note::class)) {
            Note::firstOrCreate(
                ['title' => 'Briefing Opening Shift 1'],
                [
                    'user_id' => $owner->id,
                    'author_name' => $owner->name,
                    'author_role' => 'owner',
                    'category' => 'pengumuman',
                    'content' => 'Tim Opening harap hadir 10 menit sebelum pukul 08:00 WIB untuk kalibrasi grinder dan cek stok susu.',
                ]
            );

            Note::firstOrCreate(
                ['title' => 'Checklist Kebersihan Bar & Kitchen'],
                [
                    'user_id' => $staffUsers['staff@carakita.com']['user']->id,
                    'author_name' => 'Diva Cahya',
                    'author_role' => 'staff',
                    'category' => 'operasional',
                    'content' => 'Mesin espresso sudah dibersihkan saat closing, stok sirup caramel tersisa 2 botol.',
                ]
            );
        }
    }
}
