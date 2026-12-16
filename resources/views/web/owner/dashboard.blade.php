@extends('layouts.web', [
    'title' => 'Dashboard Owner Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Dashboard Owner',
    'pageSubheading' => 'Ringkasan kehadiran harian, grafik tren mingguan, dan persetujuan izin tim'
])

@section('content')
<div class="space-y-6">

    <!-- 1. KPI Summary Cards (4 Columns) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-neutral-500">Total Karyawan Aktif</p>
                <p class="text-3xl font-extrabold text-neutral-900 mt-1">{{ $totalEmployees }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Tim Kitchen & Bar</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200 text-[#F99C19] flex items-center justify-center text-xl">
                👥
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-neutral-500">Hadir Tepat Waktu</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalHadir }}</p>
                <p class="text-[11px] text-emerald-600 font-semibold mt-1">
                    {{ $totalEmployees > 0 ? round(($totalHadir / $totalEmployees) * 100) : 0 }}% dari total staf
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-xl">
                ✓
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-neutral-500">Terlambat Hari Ini</p>
                <p class="text-3xl font-extrabold text-[#F99C19] mt-1">{{ $totalTerlambat }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Masuk lewat 08:00 WIB</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-orange-50 border border-orange-200 text-orange-600 flex items-center justify-center text-xl">
                ⏰
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-neutral-500">Izin / Belum Absen</p>
                <p class="text-3xl font-extrabold text-rose-600 mt-1">{{ $totalIzin + $belumAbsen }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">{{ $totalIzin }} izin • {{ $belumAbsen }} belum scan</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center text-xl">
                📋
            </div>
        </div>
    </div>

    <!-- 2. Charts Row (Bar Chart 7 Hari + Doughnut Status Hari Ini) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Weekly Trend Bar Chart -->
        <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-neutral-900">Grafik Tren Kehadiran 7 Hari Terakhir</h2>
                    <p class="text-xs text-neutral-500">Perbandingan staf tepat waktu, terlambat, dan izin harian</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-[11px] font-bold text-amber-800">
                    7 Hari Terakhir
                </span>
            </div>
            <div class="h-72">
                <canvas id="ownerWeeklyChart"></canvas>
            </div>
        </div>

        <!-- Today Status Doughnut Chart -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-neutral-900">Komposisi Kehadiran Hari Ini</h2>
                <p class="text-xs text-neutral-500">Distribusi status dari {{ $totalEmployees }} karyawan</p>
            </div>
            <div class="h-56 my-3 flex items-center justify-center relative">
                <canvas id="ownerTodayDoughnut"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-2 text-[11px] font-semibold pt-2 border-t border-neutral-100">
                <div class="flex items-center justify-between px-2 py-1 rounded-lg bg-emerald-50 text-emerald-700">
                    <span>Tepat Waktu</span>
                    <span class="font-extrabold">{{ $totalHadir }}</span>
                </div>
                <div class="flex items-center justify-between px-2 py-1 rounded-lg bg-amber-50 text-amber-700">
                    <span>Terlambat</span>
                    <span class="font-extrabold">{{ $totalTerlambat }}</span>
                </div>
                <div class="flex items-center justify-between px-2 py-1 rounded-lg bg-sky-50 text-sky-700">
                    <span>Izin / Sakit</span>
                    <span class="font-extrabold">{{ $totalIzin }}</span>
                </div>
                <div class="flex items-center justify-between px-2 py-1 rounded-lg bg-rose-50 text-rose-700">
                    <span>Belum Absen</span>
                    <span class="font-extrabold">{{ $belumAbsen }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Bottom Grid: Live Attendance Table + Right Side Actions -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <!-- Today's Attendance Table -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-neutral-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-extrabold text-neutral-900">Log Presensi Hari Ini</h2>
                    <p class="text-xs text-neutral-500">Verifikasi biometrik wajah & geofencing GPS Condongcatur</p>
                </div>
                <a href="{{ route('web.owner.attendance-history') }}" class="text-xs font-bold text-[#E28608] hover:underline">
                    Lihat Semua Riwayat →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-neutral-50 text-neutral-500 uppercase text-[10px] font-extrabold border-b border-neutral-200/70">
                        <tr>
                            <th class="px-5 py-3">Karyawan</th>
                            <th class="px-4 py-3">Divisi</th>
                            <th class="px-4 py-3">Masuk</th>
                            <th class="px-4 py-3">Pulang</th>
                            <th class="px-4 py-3">Skor Wajah</th>
                            <th class="px-4 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach($todayAttendances->take(8) as $att)
                            <tr class="hover:bg-neutral-50/70 transition">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-extrabold flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($att['name'], 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-neutral-900">{{ $att['name'] }}</p>
                                            <p class="text-[10px] text-neutral-400">{{ $att['email'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-neutral-600 font-medium">{{ $att['role'] }}</td>
                                <td class="px-4 py-3 font-bold text-neutral-800">{{ $att['check_in'] }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $att['check_out'] }}</td>
                                <td class="px-4 py-3">
                                    @if($att['face_score'])
                                        <span class="px-2 py-0.5 rounded-full bg-neutral-100 text-neutral-700 font-bold text-[10px]">
                                            {{ $att['face_score'] }}% match
                                        </span>
                                    @else
                                        <span class="text-neutral-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($att['status'] === 'hadir')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tepat Waktu</span>
                                    @elseif($att['status'] === 'terlambat')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Terlambat</span>
                                    @elseif(in_array($att['status'], ['izin', 'sakit']))
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-100 text-sky-700">{{ ucfirst($att['status']) }}</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-neutral-100 text-neutral-500">Belum Absen</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Panel: Pending Leave + CK AI Quick Rekap + Geofencing -->
        <div class="xl:col-span-4 space-y-5">

            <!-- Pengajuan Izin Pending -->
            <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-extrabold text-neutral-900">Pengajuan Izin Pending</h3>
                    <a href="{{ route('web.owner.leave-approvals') }}" class="text-[11px] font-bold text-[#E28608] hover:underline">Kelola →</a>
                </div>

                @if($pendingLeaves->isEmpty())
                    <p class="text-xs text-neutral-400 py-4 text-center">Tidak ada pengajuan izin yang menunggu.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach($pendingLeaves as $leave)
                            <div class="p-3 rounded-xl bg-neutral-50 border border-neutral-200/70 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-neutral-900">{{ $leave['name'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">{{ $leave['type'] }}</span>
                                </div>
                                <p class="text-[11px] text-neutral-600">{{ $leave['reason'] }}</p>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-[10px] text-neutral-400">{{ $leave['date_range'] }}</span>
                                    <div class="flex gap-1.5">
                                        <form action="{{ route('web.owner.leave', $leave['id']) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[10px] font-bold hover:bg-emerald-700">Setujui</button>
                                        </form>
                                        <form action="{{ route('web.owner.leave', $leave['id']) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-[10px] font-bold hover:bg-red-200">Tolak</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Geofencing Lokasi Kedai -->
            <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-extrabold text-neutral-900">Geofencing Kedai</h3>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Radius {{ $location->radius_meters ?? 100 }}m
                    </span>
                </div>
                <p class="text-xs font-bold text-neutral-800">{{ $location->name }}</p>
                <p class="text-[11px] text-neutral-500 mt-0.5 leading-relaxed">{{ $location->address }}</p>
                <div class="mt-3 pt-3 border-t border-neutral-100 grid grid-cols-2 gap-2 text-[11px]">
                    <div class="bg-neutral-50 p-2 rounded-xl">
                        <span class="text-neutral-400 block">Jam Masuk</span>
                        <span class="font-bold text-neutral-900">{{ substr($location->work_start_time ?? '08:00:00', 0, 5) }} WIB</span>
                    </div>
                    <div class="bg-neutral-50 p-2 rounded-xl">
                        <span class="text-neutral-400 block">Jam Pulang</span>
                        <span class="font-bold text-neutral-900">{{ substr($location->work_end_time ?? '17:00:00', 0, 5) }} WIB</span>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('modalEditLocation').classList.remove('hidden')"
                        class="mt-3 w-full py-2 rounded-xl bg-neutral-900 hover:bg-black text-white text-[11px] font-bold transition">
                    ⚙️ Edit Lokasi, Radius & Jam Kerja
                </button>
            </div>

            <!-- Asisten CK AI (Gemini + Smart Data) -->
            <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-neutral-900 flex items-center gap-1.5">
                            <span>✨</span>
                            <span>CK AI Assistant</span>
                        </h3>
                        <p class="text-[11px] text-neutral-500">Tanya rekap presensi, keterlambatan, atau izin</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ config('services.gemini.key') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                        {{ config('services.gemini.key') ? 'Gemini AI' : 'Smart Data' }}
                    </span>
                </div>

                <div id="webCkAiMessages" class="max-h-48 overflow-y-auto space-y-2 text-xs bg-neutral-50 rounded-xl p-3 border border-neutral-100">
                    <div class="text-[11px] text-neutral-500">
                        Halo Owner! Tanyakan ringkasan absensi hari ini atau ketik nama karyawan (misal: <strong>Syahla</strong>, <strong>Angga</strong>).
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="sendWebCkAi('Rekap presensi hari ini')" class="px-2.5 py-1 rounded-full bg-neutral-100 hover:bg-amber-50 text-[10px] font-bold text-neutral-700 transition">Rekap Hari Ini</button>
                    <button type="button" onclick="sendWebCkAi('Siapa yang terlambat?')" class="px-2.5 py-1 rounded-full bg-neutral-100 hover:bg-amber-50 text-[10px] font-bold text-neutral-700 transition">Siapa Terlambat?</button>
                    <button type="button" onclick="sendWebCkAi('Cek izin pending')" class="px-2.5 py-1 rounded-full bg-neutral-100 hover:bg-amber-50 text-[10px] font-bold text-neutral-700 transition">Izin Pending</button>
                </div>

                <div class="flex gap-2">
                    <input type="text" id="webCkAiInput" placeholder="Tanyakan sesuatu..."
                           class="flex-1 px-3 py-2 rounded-xl border border-neutral-300 text-xs focus:outline-none focus:ring-2 focus:ring-[#F99C19]">
                    <button type="button" onclick="sendWebCkAi()"
                            class="px-3.5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white text-xs font-extrabold transition">
                        Kirim
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Edit Geofencing & Jam Kerja -->
<div id="modalEditLocation" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-lg p-6 shadow-2xl border border-neutral-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-neutral-900">Pengaturan Geofencing & Jam Kerja</h3>
            <button type="button" onclick="document.getElementById('modalEditLocation').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700">✕</button>
        </div>

        <form action="{{ route('web.owner.location') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Nama Lokasi Kedai</label>
                <input type="text" name="name" value="{{ $location->name }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Alamat Lengkap</label>
                <input type="text" name="address" value="{{ $location->address }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Latitude</label>
                    <input type="number" step="any" name="latitude" value="{{ $location->latitude }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Longitude</label>
                    <input type="number" step="any" name="longitude" value="{{ $location->longitude }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Radius (Meter)</label>
                    <input type="number" min="10" max="5000" name="radius_meters" value="{{ $location->radius_meters ?? 100 }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Jam Masuk</label>
                    <input type="time" name="work_start_time" value="{{ substr($location->work_start_time ?? '08:00:00', 0, 5) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-neutral-700 mb-1">Jam Pulang</label>
                    <input type="time" name="work_end_time" value="{{ substr($location->work_end_time ?? '17:00:00', 0, 5) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditLocation').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500 hover:bg-neutral-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const weeklyData = @json($weeklyChart);
    const statusData = @json($statusChart);

    // 1. Bar Chart: Tren Kehadiran 7 Hari Terakhir
    new Chart(document.getElementById('ownerWeeklyChart'), {
        type: 'bar',
        data: {
            labels: weeklyData.labels,
            datasets: [
                {
                    label: 'Tepat Waktu',
                    data: weeklyData.hadir,
                    backgroundColor: '#10B981',
                    borderRadius: 6,
                    barPercentage: 0.7
                },
                {
                    label: 'Terlambat',
                    data: weeklyData.terlambat,
                    backgroundColor: '#F99C19',
                    borderRadius: 6,
                    barPercentage: 0.7
                },
                {
                    label: 'Izin / Sakit',
                    data: weeklyData.izin,
                    backgroundColor: '#38BDF8',
                    borderRadius: 6,
                    barPercentage: 0.7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' } }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                y: { beginAtZero: true, ticks: { stepSize: 2, font: { size: 11 } }, grid: { color: '#F1F1EF' } }
            }
        }
    });

    // 2. Doughnut Chart: Status Hari Ini
    new Chart(document.getElementById('ownerTodayDoughnut'), {
        type: 'doughnut',
        data: {
            labels: statusData.labels,
            datasets: [{
                data: statusData.data,
                backgroundColor: ['#10B981', '#F99C19', '#38BDF8', '#F43F5E'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: {
                legend: { display: false }
            }
        }
    });

    // 3. CK AI Assistant (Web Owner)
    async function sendWebCkAi(preset) {
        const input = document.getElementById('webCkAiInput');
        const box = document.getElementById('webCkAiMessages');
        const query = (preset || input.value || '').trim();
        if (!query || !box) return;

        const userBubble = document.createElement('div');
        userBubble.className = 'ml-auto max-w-[85%] rounded-xl bg-[#F99C19] text-white px-3 py-1.5 font-semibold';
        userBubble.textContent = query;
        box.appendChild(userBubble);

        if (!preset) input.value = '';

        const botBubble = document.createElement('div');
        botBubble.className = 'mr-auto max-w-[92%] rounded-xl bg-white border border-neutral-200 px-3 py-2 text-neutral-800';
        botBubble.textContent = 'Menganalisis data...';
        box.appendChild(botBubble);
        box.scrollTop = box.scrollHeight;

        try {
            const res = await fetch('{{ route("owner.chatbot.ask") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ question: query })
            });
            const data = await res.json();
            botBubble.textContent = '';

            const label = document.createElement('div');
            label.className = 'text-[10px] font-extrabold uppercase text-[#E28608] mb-0.5';
            label.textContent = data.engine === 'gemini' ? 'Gemini AI' : 'CK Smart Assistant';
            botBubble.appendChild(label);

            const content = document.createElement('div');
            content.className = 'whitespace-pre-line leading-relaxed';
            content.textContent = data.reply || 'Tidak ada jawaban.';
            botBubble.appendChild(content);
        } catch (e) {
            botBubble.textContent = 'Gagal terhubung ke server CK AI.';
        }
        box.scrollTop = box.scrollHeight;
    }

    document.getElementById('webCkAiInput')?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendWebCkAi();
        }
    });
</script>
@endpush
