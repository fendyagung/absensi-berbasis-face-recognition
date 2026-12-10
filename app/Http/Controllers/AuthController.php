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
        return view('auth.login', [
            'role' => $request->query('role', 'staff')
        ]);
    }

    /**
     * Tampilkan form Login Versi Web Desktop
     */
    public function showWebLogin(Request $request)
    {
        return view('web.login', [
            'role' => $request->query('role', 'owner')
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
        $requestedRole = $request->input('role', 'staff');
        $isWebMode = $request->input('mode') === 'web';
        $dbAvailable = true;

        $emailAliases = [
            'fransiskus_herdyan@gmail.com' => 'owner@carakita.com',
            'divacahya@gmail.com' => 'staff@carakita.com',
        ];

        try {
            $attemptCredentials = $credentials;
            $emailLower = strtolower($credentials['email']);
            if (isset($emailAliases[$emailLower]) && !User::where('email', $credentials['email'])->exists()) {
                $attemptCredentials['email'] = $emailAliases[$emailLower];
            }

            if (Auth::attempt($attemptCredentials, $remember)) {
                $request->session()->regenerate();
                $request->session()->forget('demo_user');
                $user = Auth::user();

                if (!$user->is_active) {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Silakan hubungi Owner.'])->withInput();
                }

                return $this->redirectBasedOnRole($user, $isWebMode);
            }
        } catch (\Throwable $e) {
            $dbAvailable = false;
        }

        // Demo fallback jika database offline atau akun demo belum di-seed
        $demoAccounts = [
            'owner@carakita.com',
            'fransiskus_herdyan@gmail.com',
            'finance@carakita.com',
            'staff@carakita.com',
            'divacahya@gmail.com',
        ];

        $shouldUseDemo = !$dbAvailable;
        if ($dbAvailable && in_array(strtolower($credentials['email']), $demoAccounts, true)) {
            try {
                $shouldUseDemo = !User::where('email', $credentials['email'])->exists();
            } catch (\Throwable $e) {
                $shouldUseDemo = true;
            }
        }

        if ($shouldUseDemo) {
            $emailLower = strtolower($credentials['email']);
            if ($requestedRole === 'owner' || str_contains($emailLower, 'owner') || $emailLower === 'fransiskus_herdyan@gmail.com') {
                $demoUser = [
                    'id' => 1,
                    'name' => 'Fransiskus Herdyan',
                    'email' => $credentials['email'],
                    'role' => 'owner',
                    'is_active' => true,
                ];
                $request->session()->put('demo_user', $demoUser);
                return redirect()->route($isWebMode ? 'web.owner.dashboard' : 'owner.dashboard');
            }

            if ($requestedRole === 'finance' || str_contains($emailLower, 'finance')) {
                $demoUser = [
                    'id' => 2,
                    'name' => 'Finance Carakita',
                    'email' => $credentials['email'],
                    'role' => 'finance',
                    'is_active' => true,
                ];
                $request->session()->put('demo_user', $demoUser);
                return redirect()->route($isWebMode ? 'web.finance.dashboard' : 'finance.dashboard');
            }

            $demoUser = [
                'id' => 3,
                'name' => 'Diva Cahya',
                'email' => $credentials['email'],
                'role' => 'staff',
                'is_active' => true,
            ];
            $request->session()->put('demo_user', $demoUser);
            return redirect()->route('staff.dashboard');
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
        return view('auth.register', [
            'role' => $request->query('role', 'staff')
        ]);
    }

    /**
     * Proses Register Karyawan Baru
     */
    public function register(Request $request)
    {
        // Jika password_confirmation tidak dikirim (desain hanya Username, Email, Password)
        if (!$request->filled('password_confirmation') && $request->filled('password')) {
            $request->merge(['password_confirmation' => $request->password]);
        }

        // Jika form mengirim field username
        if (!$request->filled('name') && $request->filled('username')) {
            $request->merge(['name' => $request->username]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'face_descriptor' => ['nullable', 'string'], // JSON vector wajah dari face-api.js
            'role' => ['nullable', 'string', 'in:owner,finance,staff'],
        ]);

        try {
            $request->validate([
                'email' => ['unique:users'],
            ]);

            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
            }

            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone_number' => $request->input('phone_number'),
                'password' => Hash::make($request->input('password')),
                'avatar' => $avatarPath,
                'face_descriptor' => $request->input('face_descriptor'),
                'role' => $request->input('role', 'staff'),
                'is_active' => true,
            ]);

            Auth::login($user);
            $request->session()->forget('demo_user');

            return $this->redirectBasedOnRole($user);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // Demo fallback saat database offline
            $role = $request->input('role', 'staff');
            $request->session()->put('demo_user', [
                'id' => 99,
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'role' => $role,
                'is_active' => true,
            ]);

            return redirect()->route($role === 'owner' ? 'owner.dashboard' : ($role === 'finance' ? 'finance.dashboard' : 'staff.dashboard'));
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['demo_user', 'demo_checked_in', 'demo_check_in_time']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('select-role');
    }

    /**
     * Pengalihan rute berdasarkan role
     */
    protected function redirectBasedOnRole(User $user, bool $isWebMode = false)
    {
        if ($user->isOwner()) {
            return redirect()->route($isWebMode ? 'web.owner.dashboard' : 'owner.dashboard');
        } elseif ($user->isFinance()) {
            return redirect()->route($isWebMode ? 'web.finance.dashboard' : 'finance.dashboard');
        }

        return redirect()->route('staff.dashboard');
    }
}
