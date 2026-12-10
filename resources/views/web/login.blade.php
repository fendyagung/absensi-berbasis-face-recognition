<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Web Dashboard - Coffee Carakita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Patrick+Hand&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-hand { font-family: 'Patrick Hand', 'Caveat', cursive; }
    </style>
</head>
<body class="min-h-screen bg-[#F7F7F5] text-neutral-900 flex items-center justify-center p-4 sm:p-8">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl border border-neutral-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Branding Panel -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#181613] via-[#262018] to-[#181613] text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-[#F99C19]/15 blur-2xl pointer-events-none"></div>
            <div class="absolute -left-16 -bottom-16 w-56 h-56 rounded-full bg-[#F99C19]/10 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-[#F99C19] text-black flex items-center justify-center font-black text-xl shadow">
                        ☕
                    </div>
                    <div>
                        <span class="font-hand text-3xl font-bold text-[#F99C19] leading-none block">Carakita</span>
                        <span class="text-[11px] font-semibold text-neutral-400 uppercase tracking-widest">Web Admin Portal</span>
                    </div>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold leading-snug tracking-tight">
                    Sistem Informasi Presensi <span class="text-[#F99C19]">Kopi CaraKita</span>
                </h1>
                <p class="text-sm text-neutral-300 mt-3 leading-relaxed">
                    Panel web desktop khusus Owner dan Finance untuk memantau grafik kehadiran, persetujuan izin, data karyawan, serta ekspor rekap gaji.
                </p>

                <div class="mt-8 space-y-3 text-xs text-neutral-300">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-lg bg-[#F99C19]/20 text-[#F99C19] flex items-center justify-center font-bold">✓</span>
                        <span>Grafik tren kehadiran mingguan & bulanan</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-lg bg-[#F99C19]/20 text-[#F99C19] flex items-center justify-center font-bold">✓</span>
                        <span>Rekap payroll otomatis & ekspor Excel CSV</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-lg bg-[#F99C19]/20 text-[#F99C19] flex items-center justify-center font-bold">✓</span>
                        <span>Terhubung dengan presensi Face Recognition & GPS mobile</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-8 mt-8 border-t border-white/10 flex items-center justify-between text-xs">
                <span class="text-neutral-400">Condongcatur, Sleman, Yogyakarta</span>
                <a href="{{ route('canvas') }}" class="text-[#F99C19] hover:underline font-bold">
                    📱 Versi Mobile
                </a>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-2xl font-extrabold text-neutral-900">Masuk ke Web Dashboard</h2>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 uppercase">Web Admin</span>
                </div>
                <p class="text-xs text-neutral-500 mb-6">
                    Pilih peran dan masuk menggunakan akun Owner atau Finance.
                </p>

                @if($errors->any())
                    <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-semibold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Role Selector Tabs -->
                <div class="grid grid-cols-2 gap-2 p-1 bg-neutral-100 rounded-2xl mb-5 text-xs font-bold">
                    <button type="button" id="btnRoleOwner" onclick="selectWebRole('owner')"
                            class="py-2.5 rounded-xl bg-[#F99C19] text-white shadow-sm transition">
                        👔 Owner
                    </button>
                    <button type="button" id="btnRoleFinance" onclick="selectWebRole('finance')"
                            class="py-2.5 rounded-xl text-neutral-600 hover:text-neutral-900 transition">
                        💰 Finance
                    </button>
                </div>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="mode" value="web">
                    <input type="hidden" name="role" id="webRoleInput" value="{{ $role === 'finance' ? 'finance' : 'owner' }}">

                    <div>
                        <label class="block text-xs font-bold text-neutral-700 mb-1.5">Email</label>
                        <input type="email" name="email" id="webEmailInput"
                               value="{{ old('email', $role === 'finance' ? 'finance@carakita.com' : 'owner@carakita.com') }}"
                               class="w-full px-4 py-3 rounded-xl border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#F99C19] focus:border-[#F99C19]"
                               required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-700 mb-1.5">Password</label>
                        <input type="password" name="password" value="password123"
                               class="w-full px-4 py-3 rounded-xl border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#F99C19] focus:border-[#F99C19]"
                               required>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold text-sm rounded-xl shadow-md transition">
                        Masuk ke Dashboard Web
                    </button>
                </form>

                <!-- Quick Demo Links -->
                <div class="mt-6 pt-5 border-t border-neutral-200">
                    <p class="text-[11px] font-bold text-neutral-400 uppercase tracking-wider mb-3">Akses Cepat Presentasi</p>
                    <div class="grid grid-cols-2 gap-2.5 text-xs font-bold">
                        <a href="{{ route('web.owner.dashboard') }}" class="px-3.5 py-2.5 rounded-xl bg-neutral-100 hover:bg-amber-50 hover:text-amber-800 border border-neutral-200 text-center transition">
                            Preview Owner Web →
                        </a>
                        <a href="{{ route('web.finance.dashboard') }}" class="px-3.5 py-2.5 rounded-xl bg-neutral-100 hover:bg-amber-50 hover:text-amber-800 border border-neutral-200 text-center transition">
                            Preview Finance Web →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectWebRole(role) {
            document.getElementById('webRoleInput').value = role;
            const emailInput = document.getElementById('webEmailInput');
            const btnOwner = document.getElementById('btnRoleOwner');
            const btnFinance = document.getElementById('btnRoleFinance');

            if (role === 'finance') {
                emailInput.value = 'finance@carakita.com';
                btnFinance.className = 'py-2.5 rounded-xl bg-[#F99C19] text-white shadow-sm transition';
                btnOwner.className = 'py-2.5 rounded-xl text-neutral-600 hover:text-neutral-900 transition';
            } else {
                emailInput.value = 'owner@carakita.com';
                btnOwner.className = 'py-2.5 rounded-xl bg-[#F99C19] text-white shadow-sm transition';
                btnFinance.className = 'py-2.5 rounded-xl text-neutral-600 hover:text-neutral-900 transition';
            }
        }
        @if(($role ?? 'owner') === 'finance')
            selectWebRole('finance');
        @endif
    </script>
</body>
</html>
