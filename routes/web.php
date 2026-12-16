<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\StaffController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Absensi Karyawan Berbasis Face Recognition
| Coffee Shop Kopi Cara Kita (Yogyakarta)
|--------------------------------------------------------------------------
*/

// ================= GUEST / PUBLIC & SHOWCASE ROUTES =================
// 1. Splash Screen
Route::get('/', function () {
    return view('splash');
})->name('splash');

// 2. Pemilihan Role (Owner, Finance, Staff)
Route::get('/select-role', function () {
    return view('select-role');
})->name('select-role');

// 3. Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// 4. Register Karyawan
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// 5. Canvas Mockup Review (Master Showcase untuk Client & Presentasi)
Route::get('/canvas', function () {
    return view('canvas');
})->name('canvas');

// ===== LAYAR TAMBAHAN FIGMA UNTUK DEMO & PREVIEW CLIENT =====
// Registrasi Wajah
Route::get('/attendance/register-face', function () {
    return view('attendance.register-face');
})->name('attendance.register-face');

// Layar Absen Sukses
Route::get('/attendance/success', function () {
    return view('attendance.success');
})->name('attendance.success');

// Layar Peta Lokasi Kedai (Show Location Figma)
Route::get('/attendance/location', function () {
    return view('attendance.location');
})->name('attendance.location');

// Layar Catatan Operasional Staf
Route::get('/staff/notes', [StaffController::class, 'notes'])->name('staff.notes');
Route::post('/staff/notes', [StaffController::class, 'storeNote'])->name('staff.notes.store');

// Layar Riwayat Presensi (Figma)
Route::get('/staff/history', function () {
    return redirect()->route('staff.dashboard', ['tab' => 'history']);
})->name('staff.history');

// Layar Profil Karyawan (Figma)
Route::get('/staff/profile-page', function () {
    return redirect()->route('staff.dashboard', ['tab' => 'profile']);
})->name('staff.profile-page');

// ===== LAYAR OWNER FIGMA MOCKUP =====
// 1. Laporan Karyawan
Route::get('/owner/report', function () {
    return view('owner.report');
})->name('owner.report');

// 2. Daftar Kehadiran Karyawan
Route::get('/owner/attendance-list', function () {
    return view('owner.attendance-list');
})->name('owner.attendance-list');

// 3. Catatan Operasional Owner
Route::get('/owner/notes', [OwnerController::class, 'mobileNotes'])->name('owner.notes');
Route::post('/owner/notes', [OwnerController::class, 'storeNote'])->name('owner.notes.store');
Route::put('/owner/notes/{id}', [OwnerController::class, 'updateNote'])->name('owner.notes.update');
Route::delete('/owner/notes/{id}', [OwnerController::class, 'deleteNote'])->name('owner.notes.delete');

// 4. Up Schedule (Jadwal)
Route::get('/owner/schedule', [OwnerController::class, 'mobileSchedule'])->name('owner.schedule');
Route::post('/owner/schedule', [OwnerController::class, 'storeSchedule'])->name('owner.schedule.store');
Route::put('/owner/schedule/{id}', [OwnerController::class, 'updateSchedule'])->name('owner.schedule.update');
Route::delete('/owner/schedule/{id}', [OwnerController::class, 'deleteSchedule'])->name('owner.schedule.delete');
Route::get('/schedules/{id}/download', [OwnerController::class, 'downloadSchedule'])->name('schedules.download');

// 5. History Absen Harian Owner
Route::get('/owner/attendance-history', function () {
    return view('owner.attendance-history');
})->name('owner.attendance-history');

// 6. Chat Bot Owner
Route::get('/owner/chatbot', function () {
    return redirect()->route('owner.dashboard', ['tab' => 'chatbot']);
})->name('owner.chatbot');
Route::post('/owner/chatbot/ask', [OwnerController::class, 'askChatbot'])->name('owner.chatbot.ask');

// 7. Profil Owner
Route::get('/owner/profile', function () {
    return redirect()->route('owner.dashboard', ['tab' => 'profile']);
})->name('owner.profile');

// Terminal Absensi Karyawan (Map & Live Clock)
Route::get('/attendance/terminal', function () {
    return view('attendance.terminal');
})->name('attendance.terminal');

// Terminal Absensi Finance (Map & Live Clock)
Route::get('/finance/terminal', function () {
    return view('finance.terminal');
})->name('finance.terminal');

// Data Karyawan (Owner)
Route::get('/owner/employees', function () {
    try {
        $employees = User::where('role', 'staff')->latest()->get();
    } catch (\Throwable $e) {
        $employees = collect();
    }
    return view('owner.employees', compact('employees'));
})->name('owner.employees');

// Riwayat Lampiran Absensi (List)
Route::get('/owner/leave-history', function () {
    return view('owner.leave-history');
})->name('owner.leave-history');

// Informasi Pengajuan Absensi & Approval
Route::get('/owner/leave-approvals', function () {
    return view('owner.leave-approvals');
})->name('owner.leave-approvals');

// Detail Profil Lampiran Absensi
Route::get('/owner/leave-detail', function () {
    return view('owner.leave-detail');
})->name('owner.leave-detail');

// Ekspor Excel / CSV Keuangan (Demo & Public Preview)
Route::get('/finance/export', [FinanceController::class, 'export'])->name('finance.export');

// ================= VERSI WEB DESKTOP (OWNER & FINANCE + GRAFIK) =================
Route::prefix('web')->name('web.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('web.owner.dashboard');
    })->name('index');

    Route::get('/login', [AuthController::class, 'showWebLogin'])->name('login');

    // Web Owner
    Route::get('/owner/dashboard', [OwnerController::class, 'webDashboard'])->name('owner.dashboard');
    Route::post('/owner/location', [OwnerController::class, 'updateLocation'])->name('owner.location');
    Route::post('/owner/profile', [OwnerController::class, 'updateProfile'])->name('owner.profile.update');
    Route::post('/owner/leave/{id}', [OwnerController::class, 'handleLeave'])->name('owner.leave');
    Route::get('/owner/report', [OwnerController::class, 'webReport'])->name('owner.report');
    Route::get('/owner/employees', [OwnerController::class, 'webEmployees'])->name('owner.employees');
    Route::post('/owner/employees', [OwnerController::class, 'storeEmployee'])->name('owner.employees.store');
    Route::put('/owner/employees/{id}', [OwnerController::class, 'updateEmployee'])->name('owner.employees.update');
    Route::post('/owner/employees/{id}/toggle', [OwnerController::class, 'toggleStatus'])->name('owner.employees.toggle');
    Route::delete('/owner/employees/{id}', [OwnerController::class, 'deleteEmployee'])->name('owner.employees.delete');
    Route::get('/owner/attendance-history', [OwnerController::class, 'webAttendanceHistory'])->name('owner.attendance-history');
    Route::get('/owner/leave-approvals', [OwnerController::class, 'webLeaveApprovals'])->name('owner.leave-approvals');
    Route::get('/owner/schedule', [OwnerController::class, 'webSchedule'])->name('owner.schedule');
    Route::get('/owner/notes', [OwnerController::class, 'webNotes'])->name('owner.notes');

    // Web Finance
    Route::get('/finance/dashboard', [FinanceController::class, 'webDashboard'])->name('finance.dashboard');
});


// ================= AUTHENTICATED ROUTES =================
Route::middleware('auth.demo')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ===== STAFF (BARISTA) =====
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
    Route::get('/attendance/scan', [AttendanceController::class, 'showScan'])->name('attendance.scan');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
    Route::post('/staff/leave', [StaffController::class, 'storeLeave'])->name('staff.leave');
    Route::post('/staff/profile', [StaffController::class, 'updateProfile'])->name('staff.profile');

    // ===== OWNER =====
    Route::get('/owner/dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
    Route::post('/owner/location', [OwnerController::class, 'updateLocation'])->name('owner.location');
    Route::post('/owner/leave/{id}', [OwnerController::class, 'handleLeave'])->name('owner.leave');
    Route::post('/owner/employee/{id}/toggle-status', [OwnerController::class, 'toggleStatus'])->name('owner.employee.toggle');
    Route::delete('/owner/employee/{id}', [OwnerController::class, 'deleteEmployee'])->name('owner.employee.delete');

    // ===== FINANCE =====
    Route::get('/finance/dashboard', [FinanceController::class, 'dashboard'])->name('finance.dashboard');
    Route::get('/finance/export-data', [FinanceController::class, 'export'])->name('finance.export.auth');
});
