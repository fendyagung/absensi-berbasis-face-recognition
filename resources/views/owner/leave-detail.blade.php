@extends('layouts.app', [
    'title' => 'Detail Lampiran Absensi - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between px-5 pt-4 pb-6 relative select-none">
    
    <!-- Top Header matching Figma -->
    <div class="flex items-center justify-between mb-2">
        <a href="{{ route('owner.leave-history') }}" class="w-9 h-9 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-neutral-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>

        <h1 class="text-xs sm:text-sm font-black text-neutral-950 uppercase tracking-wider">
            Riwayat Lampiran Absensi
        </h1>

        <div class="w-9"></div>
    </div>

    <!-- Approver Profile Section matching Figma -->
    <div class="w-full flex flex-col items-center text-center my-1">
        <div class="w-14 h-14 rounded-full bg-neutral-100 border-2 border-white shadow-md overflow-hidden flex items-center justify-center font-bold text-neutral-600 text-sm">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=120&auto=format&fit=crop&q=80" alt="Fransiskus Herdyan" class="w-full h-full object-cover">
        </div>

        <p class="text-xs font-black text-neutral-950 mt-1.5 tracking-tight">
            Fransiskusherdyan@gmail.com
        </p>

        <!-- Social Action Buttons matching Figma -->
        <div class="flex items-center justify-center space-x-4 mt-2.5">
            <!-- Facebook -->
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-[#1877F2] text-white flex items-center justify-center shadow-xs">
                    <span class="text-xs font-black">f</span>
                </div>
                <span class="text-[9px] font-semibold text-neutral-800 mt-0.5">Facebook</span>
            </div>

            <!-- Telepon / WA -->
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                </div>
                <span class="text-[9px] font-semibold text-neutral-800 mt-0.5">Telepon</span>
            </div>

            <!-- Google -->
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-white text-red-500 flex items-center justify-center shadow-xs border border-neutral-200">
                    <span class="text-xs font-black">G</span>
                </div>
                <span class="text-[9px] font-semibold text-neutral-800 mt-0.5">Google</span>
            </div>

            <!-- Instagram -->
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-amber-500 via-rose-500 to-purple-600 text-white flex items-center justify-center shadow-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
                <span class="text-[9px] font-semibold text-neutral-800 mt-0.5">Instagram</span>
            </div>
        </div>
    </div>

    <!-- Employee Detail Form Cards matching Figma -->
    <div class="flex-1 w-full space-y-2 overflow-y-auto no-scrollbar pt-2 pb-3">
        <!-- Field 1: Nama Perusahaan -->
        <div>
            <label class="block text-[11px] font-black text-neutral-950 uppercase tracking-wider mb-1">
                Nama Perusahaan
            </label>
            <div class="w-full px-4 py-2 bg-white rounded-xl shadow-xs text-xs font-semibold text-neutral-800">
                Florenzha Joanne Franqoise soares
            </div>
        </div>

        <!-- Field 2: Email -->
        <div>
            <label class="block text-[11px] font-black text-neutral-950 uppercase tracking-wider mb-1">
                Email
            </label>
            <div class="w-full px-4 py-2 bg-white rounded-xl shadow-xs text-xs font-semibold text-neutral-800">
                Florenzha@gmail.com
            </div>
        </div>

        <!-- Field 3: Telepon -->
        <div>
            <label class="block text-[11px] font-black text-neutral-950 uppercase tracking-wider mb-1">
                Telepon
            </label>
            <div class="w-full px-4 py-2 bg-white rounded-xl shadow-xs text-xs font-semibold text-neutral-800">
                08525524526
            </div>
        </div>

        <!-- Field 4: Alamat -->
        <div>
            <label class="block text-[11px] font-black text-neutral-950 uppercase tracking-wider mb-1">
                Alamat
            </label>
            <div class="w-full px-4 py-2 bg-white rounded-xl shadow-xs text-xs font-semibold text-neutral-800">
                Jln. Pembangunan Lama no. 70 Blok 7A
            </div>
        </div>

        <!-- Field 5: Pemberi Persetujuan -->
        <div>
            <label class="block text-[11px] font-black text-neutral-950 uppercase tracking-wider mb-1">
                Pemberi Persetujuan
            </label>
            <div class="w-full px-4 py-2 bg-white rounded-xl shadow-xs text-xs font-semibold text-neutral-800">
                Fransiskusherdyan@gmail.com
            </div>
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="w-full pt-2">
        <a href="{{ route('owner.leave-history') }}" 
           class="w-full py-3 bg-neutral-950 hover:bg-black text-white font-black text-xs tracking-wider rounded-full shadow-md text-center block transition">
            Kembali ke Daftar Riwayat
        </a>
    </div>

</div>
@endsection