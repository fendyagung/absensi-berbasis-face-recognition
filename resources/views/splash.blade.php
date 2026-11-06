@extends('layouts.app', [
    'title' => 'Carakita Presensi - Kehadiran Karyawan',
    'statusColor' => 'text-neutral-950',
    'homeBarColor' => 'bg-neutral-950/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<!-- Layar Splash / Home Page Murni Sesuai Mockup (Klik di mana saja atau otomatis berpindah) -->
<a href="{{ route('select-role') }}" 
   class="w-full h-full min-h-[750px] flex flex-col justify-center items-center px-6 py-12 relative select-none cursor-pointer group">
    
    <!-- Central Brand Showcase matching Figma Mockup -->
    <div class="flex flex-col items-center justify-center text-center my-auto z-10 transition-transform duration-700 transform group-hover:scale-105 animate-fade-in">
        <x-logo-carakita size="large" textColor="text-white" :showSubtitle="true" />
    </div>

    <!-- Subtle Tap Hint at bottom -->
    <div class="text-[10px] text-neutral-950/60 font-semibold tracking-widest uppercase pb-2 animate-pulse">
        Ketuk layar untuk melanjutkan
    </div>

</a>
@endsection

@push('scripts')
<script>
    // Otomatis beralih ke halaman pemilihan role setelah 2.5 detik (layaknya splash screen mobile app asli)
    setTimeout(() => {
        window.location.href = "{{ route('select-role') }}";
    }, 2500);
</script>
@endpush
