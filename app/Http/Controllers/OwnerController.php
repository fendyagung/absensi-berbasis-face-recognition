<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanyLocation;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OwnerController extends Controller
{
    /**
     * Dashboard Utama Owner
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
    public function toggleStatus($id)
    {
        $employee = User::findOrFail($id);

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

    /**
     * Hapus Akun Karyawan
     */
    public function deleteEmployee($id)
    {
        $employee = User::findOrFail($id);
        
        if ($employee->role === 'owner') {
            return back()->with('error', 'Akun Owner tidak dapat dihapus.');
        }

        $name = $employee->name;
        $employee->delete();

        return back()->with('success', "Data karyawan {$name} telah dihapus dari sistem.");
    }

    /**
     * Update Titik Koordinat GPS Kedai Kopi Cara Kita
     */
    public function updateLocation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius_meters' => 'required|integer|min:10',
            'work_start_time' => 'required',
            'work_end_time' => 'required',
        ]);

        $location = CompanyLocation::firstOrNew(['id' => 1]);
        $location->fill($validated);
        $location->save();

        return back()->with('success', 'Lokasi dan Geofencing Kedai Kopi Cara Kita berhasil diperbarui!');
    }

    /**
     * Setujui / Tolak Izin Karyawan
     */
    public function handleLeave(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $leave = LeaveRequest::findOrFail($id);
        $leave->update([
            'status' => $request->status,
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pengajuan izin telah diperbarui.');
    }
}
