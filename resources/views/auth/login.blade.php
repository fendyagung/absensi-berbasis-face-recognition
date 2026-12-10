@extends('layouts.app', [
    'title' => 'Login - Welcome Back Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-[#F99C19]'
])

@section('content')
<div class="w-full h-full min-h-[680px] sm:min-h-[750px] bg-[#F99C19] flex flex-col justify-between relative select-none">
    
    <!-- Top Section: Status Bar + Brand Logo -->
    <div class="w-full flex flex-col shrink-0">
        <!-- Status Bar (00:00) -->
        <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 text-neutral-900">
            <span class="tracking-tight text-[13px] font-bold">00:00</span>
            
            <div class="flex items-center space-x-1.5">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <rect x="2" y="16" width="3" height="4" rx="1"/>
                    <rect x="7" y="13" width="3" height="7" rx="1"/>
                    <rect x="12" y="9" width="3" height="11" rx="1"/>
                    <rect x="17" y="5" width="3" height="15" rx="1"/>
                </svg>
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.5c3.5 0 6.69 1.4 9 3.68L12 19.3 3 11.18c2.31-2.28 5.5-3.68 9-3.68z"/>
                </svg>
                <div class="flex items-center space-x-0.5">
                    <div class="w-5 h-2.5 rounded-[4px] border-[1.5px] border-neutral-900 p-0.5 flex items-center">
                        <div class="h-full w-full bg-current rounded-[1px]"></div>
                    </div>
                    <div class="w-0.5 h-1.5 bg-current rounded-r-sm"></div>
                </div>
            </div>
        </div>

        <!-- Carakita Logo Header matching Figma -->
        <div class="w-full flex justify-center items-center pt-2 pb-5 z-10">
            <x-logo-carakita size="normal" textColor="text-white" :showSubtitle="false" class="scale-90" />
        </div>
    </div>

    <!-- White Card Container (Login Form) -->
    <div class="w-full flex-1 bg-white rounded-t-[36px] shadow-2xl px-7 pt-7 pb-4 flex flex-col justify-between z-10">
        
        <div>
            <!-- Heading matching Figma: "Welcome Back" -->
            <div class="text-center sm:text-left">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">
                        Welcome <span class="text-[#F99C19]">Back</span>
                    </h1>
                    @if(request('role'))
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ request('role') === 'owner' ? 'bg-amber-100 text-amber-800' : 'bg-orange-100 text-orange-800' }}">
                            {{ request('role') }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-neutral-500 mt-1 leading-relaxed">
                    We missed you! Login to continue your journey with us.
                </p>
            </div>

            <!-- Error Notification -->
            @if($errors->any())
                <div class="mt-3 p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-3.5">
                @csrf
                <input type="hidden" name="role" value="{{ request('role', 'staff') }}">

                <!-- 1. Email Address Input -->
                <div class="w-full px-3.5 py-3 bg-white border border-neutral-300 rounded-xl flex items-center space-x-3 focus-within:border-[#F99C19] focus-within:ring-1 focus-within:ring-[#F99C19] transition">
                    <!-- Email Icon -->
                    <svg class="w-5 h-5 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email', request('role') === 'owner' ? 'owner@carakita.com' : (request('role') === 'finance' ? 'finance@carakita.com' : 'staff@carakita.com')) }}" 
                           placeholder="Email Address" 
                           class="w-full text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent focus:outline-none" 
                           required>
                </div>

                <!-- 2. Password Input -->
                <div class="w-full px-3.5 py-3 bg-white border border-neutral-300 rounded-xl flex items-center space-x-3 focus-within:border-[#F99C19] focus-within:ring-1 focus-within:ring-[#F99C19] transition">
                    <!-- Key Icon -->
                    <svg class="w-5 h-5 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    <input type="password" 
                           name="password" 
                           value="password123"
                           placeholder="Password" 
                           class="w-full text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent focus:outline-none" 
                           required>
                </div>

                <!-- Forgot Password Link (Left aligned in Figma) -->
                <div class="pt-0.5">
                    <a href="#" onclick="alert('Silakan hubungi administrator kedai untuk bantuan reset sandi.'); return false;" class="text-xs font-semibold text-[#F99C19] hover:underline">
                        Forgot Password?
                    </a>
                </div>

                <!-- Continue Button matching Figma -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3.5 bg-[#F99C19] hover:bg-[#E28608] active:scale-98 text-white font-bold text-xs sm:text-sm tracking-wide rounded-xl shadow-md transition-all text-center">
                        Continue
                    </button>
                </div>
            </form>

            <!-- Social Divider: Or login with -->
            <div class="mt-5 relative flex items-center justify-center">
                <div class="border-t border-neutral-200 w-full"></div>
                <span class="bg-white px-3 text-[11px] text-neutral-400 font-medium whitespace-nowrap">
                    Or login with
                </span>
                <div class="border-t border-neutral-200 w-full"></div>
            </div>

            <!-- Google OAuth Circular Button -->
            <div class="mt-3.5 flex justify-center">
                <button type="button" 
                        onclick="alert('Fitur Google Sign-In sedang disiapkan.');" 
                        class="w-10 h-10 rounded-full border border-neutral-200 flex items-center justify-center shadow-xs hover:bg-neutral-50 active:scale-95 transition" 
                        title="Login with Google">
                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Footer: Doesnot have an account? Signup -->
        <div class="text-center text-xs text-neutral-500 pt-4 pb-1">
            Doesnot have an account? 
            <a href="{{ route('register', ['role' => request('role')]) }}" class="font-bold text-[#F99C19] hover:underline">
                Signup
            </a>
        </div>

    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none bg-white">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</div>
@endsection
