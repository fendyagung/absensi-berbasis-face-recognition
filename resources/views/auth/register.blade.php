@extends('layouts.app', [
    'title' => 'Register Karyawan - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'bg-[#FFB800]'
])

@section('content')
<div class="w-full h-full min-h-[680px] bg-[#FFB800] flex flex-col justify-between">
    
    <!-- Top Header (Yellow Section) -->
    <div class="px-7 pt-6 pb-12 flex flex-col justify-between relative">
        <div class="flex items-center justify-between">
            <a href="{{ route('login', ['role' => request('role')]) }}" class="w-9 h-9 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-neutral-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>

            @if(request('role'))
                <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-black/10 text-neutral-900">
                    Daftar Sebagai: {{ strtoupper(request('role')) }}
                </span>
            @endif
        </div>

        <div class="mt-3">
            <h1 class="text-2xl sm:text-3xl font-black text-neutral-950 tracking-wide uppercase">
                REGISTER
            </h1>
        </div>
    </div>

    <!-- Main White Card Container with Floating Avatar Photo Upload -->
    <div class="flex-1 bg-white rounded-t-[36px] shadow-2xl px-7 pt-12 pb-5 flex flex-col justify-between relative mt-2">
        
        <!-- Error Alerts -->
        @if($errors->any())
            <div class="p-3 mb-2 rounded-2xl bg-red-50 border border-red-200 text-red-600 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Registration Form -->
        <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="hidden" name="role" value="{{ request('role', 'staff') }}">
            <input type="hidden" name="face_descriptor" id="face_descriptor" value="">

            <!-- Circular Avatar Upload Button overlapping yellow header and white card -->
            <div class="absolute -top-11 left-1/2 transform -translate-x-1/2 z-20">
                <label for="avatar-input" class="cursor-pointer group block" title="Pilih foto wajah untuk presensi biometrik">
                    <div id="avatar-preview-container" class="w-22 h-22 rounded-full bg-neutral-100 border-4 border-white shadow-lg flex flex-col items-center justify-center overflow-hidden transition-all group-hover:scale-105 group-hover:bg-neutral-200">
                        <!-- Default Camera Icon -->
                        <div id="avatar-icon-placeholder" class="flex flex-col items-center justify-center text-neutral-600">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <!-- Uploaded Image Preview -->
                        <img id="avatar-preview" src="" alt="Avatar" class="w-full h-full object-cover hidden">
                    </div>
                    <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(event)">
                </label>
            </div>
            
            <!-- Name Input -->
            <div class="space-y-0.5">
                <label for="name" class="block text-xs font-black text-neutral-900 tracking-wide">
                    Name
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       placeholder="Your Name, e.g : John Doe" 
                       class="w-full px-1 py-1.5 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                       required>
            </div>

            <!-- Email Input -->
            <div class="space-y-0.5">
                <label for="reg-email" class="block text-xs font-black text-neutral-900 tracking-wide">
                    Email
                </label>
                <input type="email" 
                       id="reg-email" 
                       name="email" 
                       value="{{ old('email') }}"
                       placeholder="Your email, e.g : johndoe@gmail.com" 
                       class="w-full px-1 py-1.5 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                       required>
            </div>

            <!-- Phone Number Input -->
            <div class="space-y-0.5">
                <label for="phone" class="block text-xs font-black text-neutral-900 tracking-wide">
                    Phone Number
                </label>
                <input type="tel" 
                       id="phone" 
                       name="phone_number" 
                       value="{{ old('phone_number') }}"
                       placeholder="Your phone number, e.g : +01 112 xxx xxx" 
                       class="w-full px-1 py-1.5 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                       required>
            </div>

            <!-- Password Input -->
            <div class="space-y-0.5">
                <label for="reg-password" class="block text-xs font-black text-neutral-900 tracking-wide">
                    Password
                </label>
                <div class="relative flex items-center">
                    <input type="password" 
                           id="reg-password" 
                           name="password" 
                           placeholder="Your password, at least 8 character." 
                           class="w-full px-1 py-1.5 pr-8 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                           required>
                    <button type="button" 
                            onclick="toggleRegPassword('reg-password', this)" 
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

            <!-- Confirm Password Input -->
            <div class="space-y-0.5">
                <label for="confirm-password" class="block text-xs font-black text-neutral-900 tracking-wide">
                    Confirm Password
                </label>
                <div class="relative flex items-center">
                    <input type="password" 
                           id="confirm-password" 
                           name="password_confirmation" 
                           placeholder="Re-type your password" 
                           class="w-full px-1 py-1.5 pr-8 text-xs text-neutral-900 placeholder:text-neutral-400 bg-transparent border-b border-neutral-300 focus:border-amber-500 focus:outline-none transition"
                           required>
                    <button type="button" 
                            onclick="toggleRegPassword('confirm-password', this)" 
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

            <!-- Submit Register Button -->
            <div class="pt-3">
                <button type="submit" 
                        class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-sm tracking-wider rounded-full shadow-lg shadow-orange-500/25 transition-all transform active:scale-95">
                    Register
                </button>
            </div>

            <!-- Login Link -->
            <div class="text-center text-[11px] text-neutral-600 pt-1">
                Already have an account? 
                <a href="{{ route('login', ['role' => request('role')]) }}" class="font-bold text-amber-600 hover:text-amber-700 transition">
                    Login here
                </a>
            </div>
        </form>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function toggleRegPassword(inputId, btn) {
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

    function previewAvatar(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatar-preview');
                const placeholder = document.getElementById('avatar-icon-placeholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
