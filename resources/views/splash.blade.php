@extends('layouts.app', [
    'title' => 'Carakita Presensi - Hadir. Tersenyum. Mulai Bekerja.',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900',
    'containerBg' => 'bg-[#F99C19]'
])

@section('content')
<!-- Splash Screen matching Figma UI Mockup -->
<a href="{{ route('select-role') }}" 
   class="w-full h-full min-h-[680px] sm:min-h-[750px] flex flex-col justify-between items-center relative select-none cursor-pointer overflow-hidden bg-[#F99C19] group">
    
    <!-- Status Bar (00:00) -->
    <div class="w-full pt-3 pb-1 px-7 flex items-center justify-between text-xs font-semibold z-20 shrink-0 text-neutral-900">
        <span class="tracking-tight text-[13px] font-bold">00:00</span>
        
        <div class="flex items-center space-x-1.5">
            <!-- Cellular Signal -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <rect x="2" y="16" width="3" height="4" rx="1"/>
                <rect x="7" y="13" width="3" height="7" rx="1"/>
                <rect x="12" y="9" width="3" height="11" rx="1"/>
                <rect x="17" y="5" width="3" height="15" rx="1"/>
            </svg>
            
            <!-- Wi-Fi -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.5c3.5 0 6.69 1.4 9 3.68L12 19.3 3 11.18c2.31-2.28 5.5-3.68 9-3.68z"/>
            </svg>

            <!-- Battery -->
            <div class="flex items-center space-x-0.5">
                <div class="w-5 h-2.5 rounded-[4px] border-[1.5px] border-neutral-900 p-0.5 flex items-center">
                    <div class="h-full w-full bg-current rounded-[1px]"></div>
                </div>
                <div class="w-0.5 h-1.5 bg-current rounded-r-sm"></div>
            </div>
        </div>
    </div>

    <!-- Hand-drawn Slogan: HADIR. TERSENYUM. MULAI BEKERJA. -->
    <div class="w-full px-6 pt-10 sm:pt-14 text-center z-10 flex flex-col items-center">
        <h1 class="font-hand text-2xl sm:text-3xl text-white font-bold tracking-wider leading-relaxed drop-shadow-xs">
            HADIR. TERSENYUM.<br>
            MULAI BEKERJA.
        </h1>
    </div>

    <!-- Floating Coffee Cups & Hands Illustration -->
    <div class="w-full flex justify-center items-end mt-auto z-10 transition-transform duration-500 group-hover:scale-102">
        <img src="{{ asset('images/splash-illustration.png') }}" 
             alt="Carakita Coffee Cups and Hands" 
             class="w-full max-w-[340px] sm:max-w-[370px] object-contain drop-shadow-md pointer-events-none select-none">
    </div>

    <!-- iOS Home Bar Indicator -->
    <div class="w-full pb-2.5 pt-1 flex justify-center items-center z-20 shrink-0 pointer-events-none">
        <div class="w-32 h-1 rounded-full bg-neutral-900 opacity-80"></div>
    </div>

</a>
@endsection

@push('scripts')
<script>
    // Otomatis beralih ke halaman Welcome / Pemilihan Role setelah 2.5 detik
    setTimeout(() => {
        window.location.href = "{{ route('select-role') }}";
    }, 2500);
</script>
@endpush
