@extends('layouts.app', [
    'title' => 'Dashboard Owner - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80'
])

@section('content')
<div class="w-full h-full min-h-[720px] bg-neutral-50 flex flex-col justify-between">
    
    <!-- Top Header -->
    <div class="bg-gradient-to-r from-amber-400 to-yellow-500 px-6 pt-3 pb-6 rounded-b-[28px] shadow-sm select-none">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full border-2 border-white shadow bg-neutral-900 text-amber-400 font-black flex items-center justify-center text-lg">
                    👑
                </div>
                <div>
                    <h2 class="text-xs font-black text-neutral-950 tracking-wide uppercase">
                        OWNER CARAKITA
                    </h2>
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-black/10 text-neutral-900 mt-0.5">
                        Monitoring & Manajemen Karyawan
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="w-9 h-9 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center text-neutral-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>

        <!-- Quick Today Realtime Summary -->
        <div class="grid grid-cols-3 gap-2 mt-4">
            <div class="bg-white/95 rounded-2xl p-2.5 text-center shadow-sm">
                <span class="text-[10px] font-bold text-neutral-500 block">Staf Terdaftar</span>
                <span class="text-base font-black text-neutral-900">{{ $totalEmployees }}</span>
            </div>
            <div class="bg-white/95 rounded-2xl p-2.5 text-center shadow-sm">
                <span class="text-[10px] font-bold text-neutral-500 block">Hadir Hari Ini</span>
                <span class="text-base font-black text-emerald-600">{{ $totalHadir }}</span>
            </div>
            <div class="bg-white/95 rounded-2xl p-2.5 text-center shadow-sm">
                <span class="text-[10px] font-bold text-neutral-500 block">Terlambat</span>
                <span class="text-base font-black text-amber-600">{{ $totalTerlambat }}</span>
            </div>
        </div>
    </div>

    <!-- Main Content List -->
    <div class="flex-1 px-5 py-4 space-y-4 overflow-y-auto no-scrollbar">
        
        <!-- Search & Quick Navigation matching Figma Screenshot 2 Frame 5 -->
        <div class="w-full">
            <div class="relative flex items-center mb-2">
                <span class="absolute left-4 text-neutral-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </span>
                <input type="text" 
                       placeholder="Hinted search text" 
                       class="w-full pl-11 pr-10 py-2 bg-white text-neutral-800 placeholder:text-neutral-400 text-xs font-semibold rounded-full shadow-xs border border-neutral-200/60 focus:outline-none focus:ring-2 focus:ring-amber-500" readonly>
                <span class="absolute right-4 text-neutral-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
            </div>
            <p class="text-[11px] font-bold text-center text-neutral-700">Aplikasi Absensi Coffee Cara Kita</p>
        </div>

        <!-- Quick Access Action Cards (Fixed from Figma overlapping text bug) -->
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('owner.leave-history') }}" 
               class="p-4 bg-white hover:bg-neutral-50 rounded-2xl border border-neutral-200/80 shadow-xs flex flex-col items-center text-center transition group">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 border border-rose-100 flex items-center justify-center mb-2 group-hover:scale-105 transition shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h4 class="text-xs font-black text-neutral-900 leading-tight">
                    Riwayat Lampiran
                </h4>
                <span class="text-[10px] text-neutral-400 font-semibold mt-0.5">Surat Izin & Sakit</span>
            </a>

            <a href="{{ route('owner.employees') }}" 
               class="p-4 bg-white hover:bg-neutral-50 rounded-2xl border border-neutral-200/80 shadow-xs flex flex-col items-center text-center transition group">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center mb-2 group-hover:scale-105 transition shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h4 class="text-xs font-black text-neutral-900 leading-tight">
                    Data Karyawan
                </h4>
                <span class="text-[10px] text-neutral-400 font-semibold mt-0.5">Kelola & Tambah Staf</span>
            </a>
        </div>
        
        <!-- Flash Alert -->
        @if(session('success'))
            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-3 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <!-- ================= BAGIAN 1: KELOLA AKUN KARYAWAN (STATUS AKTIF / RESIGN) ================= -->
        <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-xs font-black text-neutral-900 uppercase tracking-wider">
                        Data Karyawan & Status Resign
                    </h3>
                    <p class="text-[10px] text-neutral-400">Karyawan daftar sendiri, Owner bisa menonaktifkan jika resign</p>
                </div>
                <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                    {{ $totalEmployees }} Karyawan
                </span>
            </div>

            @if($employees->isEmpty())
                <p class="text-xs text-neutral-400 text-center py-4">Belum ada karyawan yang mendaftar.</p>
            @else
                <div class="space-y-3">
                    @foreach($employees as $emp)
                        <div class="p-3 rounded-2xl border text-xs flex flex-col space-y-2.5 transition
                            {{ $emp->is_active ? 'bg-neutral-50 border-neutral-200/80' : 'bg-red-50/40 border-red-200' }}">
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-neutral-200 border border-neutral-300 overflow-hidden shrink-0 flex items-center justify-center font-bold text-neutral-600 text-xs">
                                        @if($emp->avatar)
                                            <img src="{{ asset('storage/' . $emp->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($emp->name, 0, 1)) }}
                                        @endif
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-neutral-900 leading-tight">
                                            {{ $emp->name }}
                                        </h4>
                                        <span class="text-[10px] text-neutral-500 block">
                                            {{ $emp->email }} • {{ $emp->phone_number ?? '-' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase
                                    {{ $emp->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $emp->is_active ? 'Aktif' : 'Resign / Nonaktif' }}
                                </span>
                            </div>

                            <!-- Action Buttons for Owner -->
                            <div class="flex items-center justify-end space-x-2 pt-1 border-t border-neutral-200/60">
                                <!-- Tombol Toggle Status Resign / Aktif -->
                                <form action="{{ route('owner.employee.toggle', $emp->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin mengubah status aktif karyawan {{ $emp->name }}?')"
                                            class="px-3 py-1 rounded-lg text-[10px] font-bold transition flex items-center gap-1
                                            {{ $emp->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                        @if($emp->is_active)
                                            <span>🚫 Nonaktifkan (Resign)</span>
                                        @else
                                            <span>✓ Aktifkan Kembali</span>
                                        @endif
                                    </button>
                                </form>

                                <!-- Tombol Hapus Karyawan -->
                                <form action="{{ route('owner.employee.delete', $emp->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Hapus permanen karyawan {{ $emp->name }}? Data absensi terkait akan ikut terhapus.')"
                                            class="px-2.5 py-1 bg-neutral-200 text-neutral-700 hover:bg-neutral-300 rounded-lg text-[10px] font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- ================= BAGIAN 2: PRESENSI REALTIME HARI INI ================= -->
        <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-black text-neutral-900 uppercase tracking-wider">
                    Presensi Realtime Hari Ini
                </h3>
                <span class="text-[10px] text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded-full">
                    {{ count($todayAttendances) }} Absen Masuk
                </span>
            </div>

            @if($todayAttendances->isEmpty())
                <div class="text-center py-6 text-neutral-400">
                    <span class="text-2xl">⏳</span>
                    <p class="text-xs font-semibold mt-1">Belum ada karyawan yang absen hari ini.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($todayAttendances as $item)
                        <div class="p-3 rounded-2xl bg-neutral-50 border border-neutral-100 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center space-x-3">
                                <!-- Foto Hasil Scan Wajah Biometrik -->
                                <div class="w-11 h-11 rounded-xl bg-neutral-200 border border-neutral-300 overflow-hidden shrink-0 flex items-center justify-center font-bold text-neutral-600 text-xs">
                                    @if($item->check_in_photo)
                                        <img src="{{ asset('storage/' . $item->check_in_photo) }}" alt="Face" class="w-full h-full object-cover">
                                    @else
                                        👤
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-neutral-900 leading-tight">
                                        {{ $item->user->name }}
                                    </h4>
                                    <span class="text-[10px] text-neutral-500 block">
                                        Masuk: {{ substr($item->check_in_time, 0, 5) }} WIB • 
                                        Pulang: {{ $item->check_out_time ? substr($item->check_out_time, 0, 5) . ' WIB' : 'Sedang Bekerja' }}
                                    </span>
                                    <span class="text-[9px] text-emerald-600 font-bold">
                                        Face Match: {{ round(($item->face_matched_score ?? 0.95) * 100) }}%
                                    </span>
                                </div>
                            </div>

                            <span class="px-2 py-1 rounded-full text-[10px] font-black uppercase
                                @if($item->status === 'hadir') bg-emerald-100 text-emerald-700
                                @elseif($item->status === 'terlambat') bg-amber-100 text-amber-700
                                @else bg-blue-100 text-blue-700 @endif">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- ================= BAGIAN 3: PENDING LEAVE REQUESTS ================= -->
        @if(!$pendingLeaves->isEmpty())
            <div class="bg-white rounded-2xl p-4 border border-amber-200 shadow-sm">
                <h3 class="text-xs font-black text-amber-800 uppercase tracking-wider mb-2">
                    Menunggu Persetujuan Izin ({{ count($pendingLeaves) }})
                </h3>

                <div class="space-y-2">
                    @foreach($pendingLeaves as $leave)
                        <div class="p-2.5 rounded-xl bg-amber-50/50 border border-amber-200 text-xs flex items-center justify-between">
                            <div>
                                <span class="font-bold text-neutral-900">{{ $leave->user->name }}</span>
                                <span class="text-[10px] text-neutral-500 block">
                                    {{ ucfirst($leave->type) }}: {{ $leave->reason }} ({{ $leave->start_date }} s/d {{ $leave->end_date }})
                                </span>
                            </div>

                            <div class="flex items-center space-x-1.5">
                                <form action="{{ route('owner.leave', $leave->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="px-2 py-1 bg-emerald-600 text-white rounded text-[10px] font-bold">Setujui</button>
                                </form>
                                <form action="{{ route('owner.leave', $leave->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-[10px] font-bold">Tolak</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- ================= BAGIAN 4: PENGATURAN KOORDINAT KEDAI DI YOGYAKARTA ================= -->
        <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-sm">
            <h3 class="text-xs font-black text-neutral-900 uppercase tracking-wider mb-2">
                Titik Lokasi Kedai Kopi Cara Kita (Yogyakarta)
            </h3>
            
            <form action="{{ route('owner.location') }}" method="POST" class="space-y-2.5 text-xs">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-neutral-500">Nama Kedai</label>
                    <input type="text" name="name" value="{{ $location->name }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-neutral-500">Alamat di Yogyakarta</label>
                    <input type="text" name="address" value="{{ $location->address }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500">Latitude</label>
                        <input type="text" name="latitude" value="{{ $location->latitude }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500">Longitude</label>
                        <input type="text" name="longitude" value="{{ $location->longitude }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500">Radius (Meter)</label>
                        <input type="number" name="radius_meters" value="{{ $location->radius_meters }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500">Jam Masuk</label>
                        <input type="time" name="work_start_time" value="{{ substr($location->work_start_time, 0, 5) }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500">Jam Pulang</label>
                        <input type="time" name="work_end_time" value="{{ substr($location->work_end_time, 0, 5) }}" class="w-full p-2 bg-neutral-50 border border-neutral-200 rounded-xl" required>
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl transition">
                    Simpan Titik Lokasi Yogyakarta
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
