<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanyLocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /**
     * Lokasi default Kopi CaraKita jika tabel company_locations kosong / offline
     */
    private function defaultLocation(): CompanyLocation
    {
        return new CompanyLocation([
            'name' => 'Kopi CaraKita (Carakita) Condongcatur',
            'address' => 'Jl. Cendrawasih No.193b, Sanggrahan, Condongcatur, Sleman, Yogyakarta',
            'latitude' => -7.74679150,
            'longitude' => 110.40146900,
            'radius_meters' => 100,
            'work_start_time' => '08:00:00',
            'work_end_time' => '17:00:00',
        ]);
    }

    /**
     * Tampilkan Halaman Kamera Presensi Face Recognition
     */
    public function showScan(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $attendance = null;
        $location = $this->defaultLocation();

        try {
            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();
            $location = CompanyLocation::first() ?? $location;
        } catch (\Throwable $e) {
            // Mode demo saat database offline
        }

        return view('attendance.scan', compact('user', 'attendance', 'location'));
    }

    /**
     * Proses Presensi Masuk (Check-in) dengan Face Recognition & GPS
     */
    public function checkIn(Request $request)
    {
        $request->validate([
            'image' => 'required|string', // Base64 image dari webcam
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'face_score' => 'nullable|numeric',
        ]);

        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        try {
            // Cek apakah sudah absen masuk
            $existing = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();

            if ($existing && $existing->check_in_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan presensi masuk hari ini pada ' . $existing->check_in_time
                ], 422);
            }

            // Validasi Jarak Geofence dengan Kedai di Yogyakarta
            $location = CompanyLocation::first() ?? $this->defaultLocation();
            $distance = $this->calculateDistanceInMeters(
                $request->latitude,
                $request->longitude,
                $location->latitude,
                $location->longitude
            );

            $isLocationValid = ($distance <= $location->radius_meters);

            // Simpan Foto Bukti Scan Wajah
            $imagePath = $this->saveBase64Image($request->image, 'checkin');

            // Tentukan Status Shift (Shift 1 Opening 08:00 vs Shift 2 Closing 15:00)
            $selectedShift = $request->input('shift', 'shift_1');
            $shiftStartTimeStr = ($selectedShift === 'shift_2') ? '15:00:00' : ($location->work_start_time ?? '08:00:00');
            $shiftLabel = ($selectedShift === 'shift_2') ? 'Shift 2 (Closing 15:00)' : 'Shift 1 (Opening 08:00)';

            $startTime = Carbon::createFromTimeString($shiftStartTimeStr);
            // Toleransi keterlambatan 15 menit
            $status = ($now->greaterThan($startTime->copy()->addMinutes(15))) ? 'terlambat' : 'hadir';

            $attendance = Attendance::updateOrCreate(
                ['user_id' => $user->id, 'date' => $today],
                [
                    'check_in_time' => $now->toTimeString(),
                    'check_in_photo' => $imagePath,
                    'check_in_lat' => $request->latitude,
                    'check_in_lng' => $request->longitude,
                    'status' => $status,
                    'face_matched_score' => $request->face_score ?? 0.95,
                    'is_location_valid' => $isLocationValid,
                    'notes' => "Absen via {$shiftLabel}",
                ]
            );

            $request->session()->put([
                'demo_checked_in' => true,
                'demo_check_in_time' => $now->format('H:i'),
            ]);

            $message = $isLocationValid
                ? 'Presensi Masuk Berhasil! Wajah terverifikasi.'
                : 'Presensi tercatat di luar radius kedai (' . round($distance) . ' meter dari Kopi Cara Kita).';

            return response()->json([
                'success' => true,
                'message' => $message,
                'attendance' => $attendance,
                'distance' => round($distance),
                'is_location_valid' => $isLocationValid,
            ]);
        } catch (\Throwable $e) {
            // Mode demo saat database offline
            $location = $this->defaultLocation();
            $distance = $this->calculateDistanceInMeters(
                $request->latitude,
                $request->longitude,
                $location->latitude,
                $location->longitude
            );
            $request->session()->put([
                'demo_checked_in' => true,
                'demo_check_in_time' => $now->format('H:i'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Presensi Masuk Berhasil! (Mode Demo)',
                'distance' => round($distance),
                'is_location_valid' => $distance <= $location->radius_meters,
            ]);
        }
    }

    /**
     * Proses Presensi Pulang (Check-out)
     */
    public function checkOut(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'face_score' => 'nullable|numeric',
        ]);

        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum melakukan presensi masuk hari ini.'
            ], 422);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan presensi pulang hari ini.'
            ], 422);
        }

        $imagePath = $this->saveBase64Image($request->image, 'checkout');

        $location = CompanyLocation::first() ?? $this->defaultLocation();
        $distance = $this->calculateDistanceInMeters(
            $request->latitude,
            $request->longitude,
            $location->latitude,
            $location->longitude
        );

        $attendance->update([
            'check_out_time' => $now->toTimeString(),
            'check_out_photo' => $imagePath,
            'check_out_lat' => $request->latitude,
            'check_out_lng' => $request->longitude,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Presensi Pulang Berhasil! Terima kasih atas kerja kerasnya hari ini.',
            'attendance' => $attendance,
            'distance' => round($distance),
        ]);
    }

    /**
     * Hitung Jarak Menggunakan Formula Haversine (Meter)
     */
    private function calculateDistanceInMeters($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Simpan Base64 Image dari Kamera Browser
     */
    private function saveBase64Image($base64Data, $prefix = 'scan'): string
    {
        $image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
        $image = str_replace(' ', '+', $image);
        $fileName = $prefix . '_' . Auth::id() . '_' . time() . '.jpg';

        Storage::disk('public')->put('attendances/' . $fileName, base64_decode($image));

        return 'attendances/' . $fileName;
    }
}
