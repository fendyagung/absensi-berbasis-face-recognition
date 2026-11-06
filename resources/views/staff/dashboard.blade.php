@extends('layouts.app', [
    'title' => 'Dashboard Karyawan - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80'
])

@section('content')
<div class="w-full h-full min-h-[720px] bg-neutral-50 flex flex-col justify-between">
    
    <!-- Top Bar with User Profile & Logout -->
    <div class="bg-gradient-to-r from-amber-400 to-yellow-400 px-6 pt-3 pb-6 rounded-b-[28px] shadow-sm select-none">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full border-2 border-white shadow overflow-hidden bg-neutral-100 flex items-center justify-center font-black text-amber-600 text-lg">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h2 class="text-xs font-black text-neutral-900 tracking-wide uppercase">
                        {{ $user->name }}
                    </h2>
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-black/10 text-neutral-900 mt-0.5">
                        {{ $user->role === 'staff' ? 'BARISTA / STAFF' : strtoupper($user->role) }}
                    </span>
                </div>
            </div>

            <!-- Settings & Logout Actions -->
            <div class="flex items-center space-x-1.5">
                <button type="button" 
                        onclick="document.getElementById('modalProfile').classList.remove('hidden')" 
                        title="Pengaturan Akun & Sandi" 
                        class="w-9 h-9 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center text-neutral-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="w-9 h-9 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center text-neutral-900 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Today Attendance Status Card -->
        <div class="mt-4 bg-white rounded-2xl p-4 shadow-md flex items-center justify-between border border-amber-100">
            <div>
                <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider block">
                    Presensi Hari Ini ({{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }})
                </span>
                
                @if(!$todayAttendance)
                    <p class="text-sm font-black text-neutral-800 mt-1">Belum Melakukan Absen</p>
                    <span class="inline-block text-[11px] font-semibold text-amber-600 mt-0.5">Silakan scan wajah untuk masuk</span>
                @elseif($todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                    <p class="text-sm font-black text-emerald-600 mt-1">Masuk: {{ substr($todayAttendance->check_in_time, 0, 5) }} WIB</p>
                    <span class="inline-block text-[11px] font-semibold text-neutral-500 mt-0.5">Jangan lupa absen pulang nanti</span>
                @else
                    <p class="text-sm font-black text-neutral-900 mt-1">Selesai Kerja Hari Ini</p>
                    <span class="inline-block text-[11px] font-semibold text-emerald-600 mt-0.5">
                        {{ substr($todayAttendance->check_in_time, 0, 5) }} - {{ substr($todayAttendance->check_out_time, 0, 5) }} WIB
                    </span>
                @endif
            </div>

            <div class="text-2xl">
                @if(!$todayAttendance)
                    ⏰
                @elseif($todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                    ☕
                @else
                    ✅
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 px-5 py-4 space-y-4 overflow-y-auto no-scrollbar">
        
        <!-- Search & App Title matching Figma Screenshot 2 Frame 2 -->
        <div class="w-full">
            <div class="relative flex items-center mb-1">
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

        <!-- Big Square Button: REGISTRASI WAJAH matching Figma -->
        <div class="w-full flex justify-center py-1">
            <a href="{{ route('attendance.register-face') }}" 
               class="w-36 h-36 bg-white hover:bg-neutral-50 rounded-3xl border-2 border-emerald-100 shadow-md flex flex-col items-center justify-center p-3 text-center transition transform active:scale-95 group">
                <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-1 text-3xl group-hover:scale-110 transition">
                    😊
                </div>
                <span class="text-xs font-black text-neutral-900 tracking-wide mt-1">
                    Registrasi Wajah
                </span>
                <span class="text-[9px] text-emerald-600 font-bold">Biometrik AI</span>
            </a>
        </div>

        <!-- Quick Terminal Clock & Map Link -->
        <a href="{{ route('attendance.terminal') }}" 
           class="w-full py-2.5 px-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-800 flex items-center justify-between text-xs font-bold hover:bg-amber-500/20 transition">
            <span class="flex items-center gap-2">
                <span>📍</span>
                <span>Buka Terminal Absensi & Peta Condongcatur</span>
            </span>
            <span class="text-xs">→</span>
        </a>
        
        <!-- Big Prominent Button: SCAN WAJAH PRESENSI -->
        <a href="{{ route('attendance.scan') }}" 
           class="w-full py-4 px-5 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 text-white shadow-lg shadow-orange-500/25 flex items-center justify-between transform active:scale-98 transition duration-200 group">
            <div class="flex items-center space-x-3.5">
                <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center text-xl group-hover:scale-110 transition">
                    📸
                </div>
                <div class="text-left">
                    <h3 class="font-black text-sm tracking-wide leading-tight">
                        @if(!$todayAttendance)
                            SCAN WAJAH MASUK
                        @elseif($todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                            SCAN WAJAH PULANG
                        @else
                            LIHAT SCAN PRESENSI
                        @endif
                    </h3>
                    <p class="text-[11px] text-white/80 font-medium">Biometrik Face Recognition & GPS</p>
                </div>
            </div>

            <svg class="w-5 h-5 text-white/80 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </a>

        <!-- Monthly Attendance Statistics Badges -->
        <div class="grid grid-cols-3 gap-2.5">
            <div class="bg-white p-3 rounded-2xl border border-neutral-200/80 shadow-sm text-center">
                <span class="text-xs text-neutral-400 font-bold block">Hadir</span>
                <span class="text-lg font-black text-emerald-600">{{ $totalHadir }}</span>
                <span class="text-[9px] text-neutral-400 block">Hari</span>
            </div>
            <div class="bg-white p-3 rounded-2xl border border-neutral-200/80 shadow-sm text-center">
                <span class="text-xs text-neutral-400 font-bold block">Terlambat</span>
                <span class="text-lg font-black text-amber-500">{{ $totalTerlambat }}</span>
                <span class="text-[9px] text-neutral-400 block">Kali</span>
            </div>
            <div class="bg-white p-3 rounded-2xl border border-neutral-200/80 shadow-sm text-center">
                <span class="text-xs text-neutral-400 font-bold block">Izin/Sakit</span>
                <span class="text-lg font-black text-blue-500">{{ $totalIzin }}</span>
                <span class="text-[9px] text-neutral-400 block">Hari</span>
            </div>
        </div>

        <!-- Recent Attendance History -->
        <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-xs font-black text-neutral-900 uppercase tracking-wider">
                    Riwayat Presensi Terbaru
                </h4>
                <span class="text-[10px] text-amber-600 font-bold">5 Hari Terakhir</span>
            </div>

            @if($recentAttendances->isEmpty())
                <p class="text-xs text-neutral-400 text-center py-4">Belum ada catatan presensi.</p>
            @else
                <div class="space-y-2.5">
                    @foreach($recentAttendances as $item)
                        <div class="flex items-center justify-between p-2 rounded-xl bg-neutral-50 border border-neutral-100 text-xs">
                            <div>
                                <span class="font-bold text-neutral-800 block">
                                    {{ \Carbon\Carbon::parse($item->date)->isoFormat('dddd, D MMM') }}
                                </span>
                                <span class="text-[10px] text-neutral-400">
                                    Masuk: {{ substr($item->check_in_time, 0, 5) ?? '-' }} • Pulang: {{ substr($item->check_out_time, 0, 5) ?? '-' }}
                                </span>
                            </div>

                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase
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

        <!-- Form Pengajuan Izin / Sakit Section -->
        <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-sm">
            <h4 class="text-xs font-black text-neutral-900 uppercase tracking-wider mb-2">
                Pengajuan Izin / Sakit
            </h4>
            <form action="{{ route('staff.leave') }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500 mb-0.5">Jenis</label>
                        <select name="type" class="w-full text-xs p-2 bg-neutral-50 border border-neutral-200 rounded-xl focus:outline-none">
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="cuti">Cuti</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-neutral-500 mb-0.5">Mulai Tanggal</label>
                        <input type="date" name="start_date" value="{{ date('Y-m-d') }}" class="w-full text-xs p-2 bg-neutral-50 border border-neutral-200 rounded-xl focus:outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-neutral-500 mb-0.5">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="w-full text-xs p-2 bg-neutral-50 border border-neutral-200 rounded-xl focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-neutral-500 mb-0.5">Alasan</label>
                    <textarea name="reason" rows="2" placeholder="Tuliskan keterangan izin..." class="w-full text-xs p-2 bg-neutral-50 border border-neutral-200 rounded-xl focus:outline-none" required></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 bg-neutral-900 hover:bg-black text-white text-xs font-bold rounded-xl transition">
                    Kirim Pengajuan Izin
                </button>
            </form>
        </div>

    </div>

</div>

<!-- Modal Pengaturan Akun & Ganti Password -->
<div id="modalProfile" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-sm p-6 shadow-2xl relative animate-scale-up">
        <h3 class="text-sm font-black text-neutral-900 uppercase tracking-wider mb-2">
            Pengaturan Akun & Sandi
        </h3>
        <p class="text-xs text-neutral-500 mb-4">Perbarui nomor telepon WhatsApp atau ganti kata sandi login Anda.</p>

        <form action="{{ route('staff.profile') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">Nomor WhatsApp Aktif</label>
                <input type="text" name="phone_number" value="{{ $user->phone_number }}" placeholder="081234567890" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
            </div>

            <div class="border-t border-neutral-100 pt-2">
                <span class="block text-[10px] font-bold text-neutral-400 uppercase tracking-wider mb-2">Ganti Kata Sandi (Opsional)</span>
                
                <div class="space-y-2">
                    <div>
                        <label class="block text-[11px] font-bold text-neutral-700">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" placeholder="••••••••" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-neutral-700">Kata Sandi Baru (Min. 8 Karakter)</label>
                        <input type="password" name="new_password" placeholder="••••••••" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-neutral-700">Ulangi Kata Sandi Baru</label>
                        <input type="password" name="new_password_confirmation" placeholder="••••••••" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalProfile').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-neutral-500 hover:text-neutral-800">Batal</button>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-xs font-bold rounded-xl shadow">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
