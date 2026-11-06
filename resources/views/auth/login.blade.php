@extends('layouts.app', [
    'title' => 'Login - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'bg-[#FFB800]'
])

@section('content')
<div class="w-full h-full min-h-[680px] bg-[#FFB800] flex flex-col justify-between">
    
    <!-- Top Header (Yellow Section) -->
    <div class="px-7 pt-6 pb-6 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <a href="{{ route('select-role') }}" class="w-9 h-9 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-neutral-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>

            @if(request('role'))
                <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-black/10 text-neutral-900">
                    Masuk Sebagai: {{ strtoupper(request('role')) }}
                </span>
            @endif
        </div>

        <div class="mt-4">
            <h1 class="text-2xl sm:text-3xl font-black text-neutral-950 tracking-wide uppercase">
                LOGIN
            </h1>
        </div>
    </div>

    <!-- Main White Card Form -->
    <div class="flex-1 bg-white rounded-t-[36px] shadow-2xl px-7 pt-6 pb-4 flex flex-col justify-between">
        
        <!-- Error Alerts -->
        @if($errors->any())
            <div class="p-3 mb-2 rounded-2xl bg-red-50 border border-red-200 text-red-600 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="role" value="{{ request('role', 'staff') }}">
            
            <!-- Email Input -->
            <div class="space-y-1">
                <label for="email" class="block text-xs sm:text-sm font-black text-neutral-900 tracking-wide">
                    Email
                </label>
                <div class="relative">
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', request('role') === 'owner' ? 'owner@carakita.com' : (request('role') === 'finance' ? 'finance@carakita.com' : 'staff@carakita.com')) }}"
                           placeholder="Enter your email" 
                           class="w-full px-1 py-2 text-xs sm:text-sm text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                           required>
                </div>
            </div>

            <!-- Password Input -->
            <div class="space-y-1 pt-1">
                <label for="password" class="block text-xs sm:text-sm font-black text-neutral-900 tracking-wide">
                    Password
                </label>
                <div class="relative flex items-center">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           value="password123"
                           placeholder="Enter your password" 
                           class="w-full px-1 py-2 pr-9 text-xs sm:text-sm text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                           required>
                    
                    <!-- Toggle Password Visibility -->
                    <button type="button" 
                            onclick="togglePasswordVisibility('password', this)" 
                            class="absolute right-1 text-neutral-400 hover:text-neutral-600 focus:outline-none p-1">
                        <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Stay Logged In & Forgot Password -->
            <div class="flex items-center justify-between text-[11px] pt-1">
                <label class="flex items-center space-x-1.5 text-neutral-500 cursor-pointer select-none">
                    <input type="checkbox" name="remember" checked class="w-3.5 h-3.5 text-amber-500 rounded border-neutral-300 focus:ring-amber-400">
                    <span>Stay logged in?</span>
                </label>

                <a href="#" onclick="alert('Silakan hubungi administrator kedai untuk bantuan reset sandi.'); return false;" class="text-neutral-400 hover:text-amber-600 transition">
                    Forgot Password?
                </a>
            </div>

            <!-- Login Button -->
            <div class="pt-2">
                <button type="submit" 
                        class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-sm tracking-wider rounded-full shadow-lg shadow-orange-500/25 transition-all transform active:scale-95">
                    Login
                </button>
            </div>

            <!-- Link Register -->
            <div class="text-center text-[11px] text-neutral-600 pt-1">
                Don't have an account yet? 
                <a href="{{ route('register', ['role' => request('role')]) }}" class="font-bold text-amber-600 hover:text-amber-700 transition">
                    Register here
                </a>
            </div>
        </form>

        <!-- Social Login -->
        <div class="mt-4 pt-3 border-t border-neutral-100 flex flex-col items-center">
            <span class="text-[11px] font-medium text-neutral-400 relative px-4 bg-white -mt-5">
                Or login with
            </span>

            <div class="flex items-center justify-center space-x-4 mt-3">
                <button type="button" 
                        onclick="alert('Fitur login Google akan diintegrasikan!');"
                        class="w-9 h-9 rounded-full bg-neutral-50 hover:bg-neutral-100 border border-neutral-200 flex items-center justify-center shadow-sm transition transform hover:scale-110 active:scale-95">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.6l3.1-3.1C17.3 1.7 14.8 1 12 1 7.5 1 3.7 3.6 1.9 7.3l3.7 2.9C6.5 7.4 9 5 12 5z"/>
                        <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/>
                        <path fill="#FBBC05" d="M5.6 14.8c-.2-.7-.4-1.5-.4-2.8s.2-2.1.4-2.8L1.9 6.3C.7 8.7 0 10.3 0 12s.7 3.3 1.9 5.7l3.7-2.9z"/>
                        <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3 0-5.5-2.4-6.4-5.2L1.9 16C3.7 19.7 7.5 23 12 23z"/>
                    </svg>
                </button>

                <button type="button" 
                        onclick="alert('Fitur login Facebook akan diintegrasikan!');"
                        class="w-9 h-9 rounded-full bg-neutral-50 hover:bg-neutral-100 border border-neutral-200 flex items-center justify-center shadow-sm transition transform hover:scale-110 active:scale-95">
                    <svg class="w-4 h-4 fill-[#1877F2]" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </button>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }
</script>
@endpush
