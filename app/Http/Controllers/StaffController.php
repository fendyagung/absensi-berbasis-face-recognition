<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanyLocation;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Dashboard Karyawan / Barista
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $currentTab = $request->query('tab', 'home');

        $todayAttendance = null;
        $attendancesThisMonth = collect();
        $totalHadir = 0;
        $totalTerlambat = 0;
        $totalIzin = 0;
        $recentAttendances = collect();
        $location = null;

        try {
            // Presensi hari ini
            $todayAttendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();

            // Ringkasan bulan ini
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

            $attendancesThisMonth = Attendance::where('user_id', $user->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            $totalHadir = $attendancesThisMonth->whereIn('status', ['hadir', 'terlambat'])->count();
            $totalTerlambat = $attendancesThisMonth->where('status', 'terlambat')->count();
            $totalIzin = LeaveRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                ->count();

            // Riwayat 5 hari terakhir
            $recentAttendances = Attendance::where('user_id', $user->id)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get();

            $location = CompanyLocation::first();
        } catch (\Throwable $e) {
            // Mode demo saat database offline
            $totalHadir = $request->session()->get('demo_checked_in') ? 1 : 0;
        }

        return view('staff.dashboard', compact(
            'user',
            'todayAttendance',
            'attendancesThisMonth',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'recentAttendances',
            'location',
            'currentTab'
        ));
    }

    /**
     * Pengajuan Izin / Sakit
     */
    public function storeLeave(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:izin,sakit,cuti',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|image|max:2048',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan izin berhasil dikirim untuk ditinjau oleh Owner.');
    }

    /**
     * Update Nomor Telepon & Ganti Password Mandiri Staf
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'phone_number' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        if (!empty($validated['phone_number'])) {
            $user->phone_number = $validated['phone_number'];
        }

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->with('error', 'Kata sandi saat ini tidak cocok.');
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return back()->with('success', 'Profil dan kata sandi Anda berhasil diperbarui!');
    }
}
