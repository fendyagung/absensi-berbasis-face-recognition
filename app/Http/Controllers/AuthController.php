<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    /**
     * Tampilkan form Login
     */
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login', [
            'role' => $request->query('role', 'staff')
        ]);
    }

    /**
     * Proses Login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Silakan hubungi Owner.'])->withInput();
            }

            // Validasi jika pengguna login lewat role tertentu
            $requestedRole = $request->input('role');
            if ($requestedRole && strtolower($user->role) !== strtolower($requestedRole)) {
                // Beri peringatan tapi tetap izinkan atau redirect sesuai role aslinya
            }

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan form Register Karyawan
     */
    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register', [
            'role' => $request->query('role', 'staff')
        ]);
    }

    /**
     * Proses Register Karyawan Baru
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'face_descriptor' => ['nullable', 'string'], // JSON vector wajah dari face-api.js
            'role' => ['nullable', 'string', 'in:owner,finance,staff'],
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'avatar' => $avatarPath,
            'face_descriptor' => $request->input('face_descriptor'),
            'role' => $validated['role'] ?? 'staff',
            'is_active' => true,
        ]);

        Auth::login($user);

        return $this->redirectBasedOnRole($user);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('select-role');
    }

    /**
     * Pengalihan rute berdasarkan role
     */
    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard');
        } elseif ($user->isFinance()) {
            return redirect()->route('finance.dashboard');
        }

        return redirect()->route('staff.dashboard');
    }
}
