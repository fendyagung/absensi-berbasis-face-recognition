@extends('layouts.app', [
    'title' => 'Data Karyawan - Coffee Carakita',
    'statusColor' => 'text-neutral-900',
    'homeBarColor' => 'bg-neutral-900/80',
    'containerBg' => 'brand-gradient'
])

@section('content')
<div class="w-full h-full min-h-[720px] flex flex-col justify-between px-6 pt-5 pb-6 relative select-none">
    
    <!-- Top Search Bar matching Figma -->
    <div class="w-full">
        <div class="relative flex items-center">
            <span class="absolute left-4 text-neutral-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </span>
            <input type="text" 
                   id="searchEmployee" 
                   placeholder="Cari nama karyawan..." 
                   class="w-full pl-11 pr-10 py-2.5 bg-white/95 text-neutral-800 placeholder:text-neutral-400 text-xs font-semibold rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
            <span class="absolute right-4 text-neutral-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
        </div>
    </div>

    <!-- Title Badge & Add Button Section -->
    <div class="w-full flex flex-col items-center mt-4 mb-3 space-y-2.5">
        <!-- Title Pill -->
        <div class="px-5 py-1.5 bg-white rounded-full shadow-xs flex items-center gap-2">
            <h1 class="text-xs sm:text-sm font-black text-neutral-900 tracking-wider">
                Data Karyawan
            </h1>
            <span id="badgeCounter" class="text-[10px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">
                4 dari 10 Aktif
            </span>
        </div>

        <!-- Add Employee Pill Button -->
        <button type="button" 
                onclick="document.getElementById('modalAddEmployee').classList.remove('hidden')"
                class="px-5 py-2 bg-neutral-950 hover:bg-black text-white text-xs font-black rounded-full shadow-md flex items-center gap-1.5 transition transform active:scale-95">
            <span class="text-sm leading-none">+</span>
            <span>Data Karyawan</span>
        </button>
    </div>

    <!-- Employee List Container (Compact 4 Items Preview) -->
    <div class="flex-1 w-full space-y-2 overflow-y-auto no-scrollbar pb-2" id="employeeListContainer">
        @if(session('success'))
            <div class="p-2.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                ✓ {{ session('success') }}
            </div>
        @endif

        @php
            $overrides = session('demo_employees_overrides', []);
            if (isset($employees) && $employees->isNotEmpty()) {
                $allStaff = $employees->map(fn($e) => [
                    'id' => $e->id,
                    'name' => $e->name,
                    'role' => 'Barista / Staf',
                    'email' => $e->email,
                    'phone_number' => $e->phone_number ?? '',
                ])->values()->all();
            } else {
                $allStaff = collect([
                    ['id' => 101, 'name' => 'Bimbi', 'role' => 'Kitchen Part-time', 'email' => 'bimbi@carakita.com', 'phone_number' => '081234560001'],
                    ['id' => 102, 'name' => 'Angga', 'role' => 'Kitchen Part-time', 'email' => 'angga@carakita.com', 'phone_number' => '081234560002'],
                    ['id' => 103, 'name' => 'Oca', 'role' => 'Kitchen Part-time', 'email' => 'oca@carakita.com', 'phone_number' => '081234560003'],
                    ['id' => 104, 'name' => 'Lala', 'role' => 'Kitchen Part-time', 'email' => 'lala@carakita.com', 'phone_number' => '081234560004'],
                    ['id' => 105, 'name' => 'Renja', 'role' => 'Kitchen Full-time', 'email' => 'renja@carakita.com', 'phone_number' => '081234560005'],
                    ['id' => 106, 'name' => 'Diva Cahya', 'role' => 'Kitchen Full-time', 'email' => 'divacahya@gmail.com', 'phone_number' => '081234567892'],
                    ['id' => 107, 'name' => 'Sarah', 'role' => 'Bar Part-time', 'email' => 'sarah@carakita.com', 'phone_number' => '081234560007'],
                    ['id' => 108, 'name' => 'Awa', 'role' => 'Bar Part-time', 'email' => 'awa@carakita.com', 'phone_number' => '081234560008'],
                    ['id' => 109, 'name' => 'Zul', 'role' => 'Bar Part-time', 'email' => 'zul@carakita.com', 'phone_number' => '081234560009'],
                    ['id' => 110, 'name' => 'Zaim', 'role' => 'Bar Part-time', 'email' => 'zaim@carakita.com', 'phone_number' => '081234560010'],
                    ['id' => 111, 'name' => 'Syahla', 'role' => 'Bar Full-time', 'email' => 'syahla@carakita.com', 'phone_number' => '081234560011'],
                    ['id' => 112, 'name' => 'Gigih', 'role' => 'Bar Full-time', 'email' => 'gigih@carakita.com', 'phone_number' => '081234560012'],
                ])->map(function ($s) use ($overrides) {
                    $ov = $overrides[$s['id']] ?? [];
                    $s['name'] = $ov['name'] ?? $s['name'];
                    $s['email'] = $ov['email'] ?? $s['email'];
                    $s['phone_number'] = $ov['phone_number'] ?? $s['phone_number'];
                    return $s;
                })->all();
            }
            $totalCount = count($allStaff);
        @endphp

        @foreach($allStaff as $index => $emp)
            <div class="employee-item w-full py-2.5 px-4 bg-white/95 hover:bg-white rounded-full shadow-xs flex items-center justify-between transition-all duration-300 {{ $index >= 4 ? 'hidden extra-employee' : '' }}" 
                 data-name="{{ strtolower($emp['name']) }}"
                 data-index="{{ $index }}">
                
                <div class="flex items-center space-x-2.5">
                    <div class="w-7 h-7 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($emp['name'], 0, 1)) }}
                    </div>
                    <div>
                        <span class="text-xs sm:text-[13px] font-bold text-neutral-900 tracking-wide block leading-tight">
                            {{ $emp['name'] }}
                        </span>
                        <span class="text-[9px] text-neutral-400 font-medium block">
                            {{ $emp['role'] }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center space-x-2 text-neutral-500">
                    <button type="button" 
                            onclick='openMobileEditEmployee(@json($emp))'
                            class="p-1 hover:text-amber-600 transition" 
                            title="Edit Data">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>

                    <form action="{{ route('web.owner.employees.delete', $emp['id']) }}" method="POST" onsubmit="return confirm('Hapus data karyawan {{ $emp['name'] }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="p-1 hover:text-red-600 transition" 
                                title="Hapus Karyawan">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- Interactive "Lihat Semua Karyawan" Toggle Pill -->
        <div class="pt-1" id="toggleWrapper">
            <button type="button" 
                    id="btnToggleEmployees" 
                    onclick="toggleExpandEmployees()"
                    class="w-full py-2.5 px-4 bg-white/75 hover:bg-white text-neutral-900 rounded-full shadow-xs text-xs font-black tracking-wider flex items-center justify-center gap-2 border border-white/60 transition-all transform active:scale-98">
                <span>👥</span>
                <span id="toggleLabel">Lihat Semua Karyawan ({{ $totalCount }}) ➔</span>
            </button>
        </div>
    </div>

    <!-- Back Navigation Link -->
    <div class="w-full pt-2 flex justify-center">
        <a href="{{ route('owner.dashboard') }}" class="text-[11px] font-bold text-neutral-900/80 hover:text-neutral-950 flex items-center gap-1.5 bg-white/40 hover:bg-white/70 px-4 py-1.5 rounded-full transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali ke Dashboard Owner</span>
        </a>
    </div>

</div>

<!-- Modal Tambah Karyawan -->
<div id="modalAddEmployee" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-sm p-6 shadow-2xl relative animate-scale-up">
        <h3 class="text-sm font-black text-neutral-900 uppercase tracking-wider mb-2">
            + Tambah Data Karyawan
        </h3>
        <p class="text-xs text-neutral-500 mb-4">Tambahkan staf barista baru untuk absensi biometrik Kopi Cara Kita.</p>

        <form onsubmit="event.preventDefault(); addNewEmployee();" class="space-y-3">
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">Nama Lengkap</label>
                <input type="text" id="newEmpName" required placeholder="Contoh: Rian Saputra" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">Email</label>
                <input type="email" id="newEmpEmail" required placeholder="rian@carakita.com" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">Peran / Posisi</label>
                <select id="newEmpRole" class="w-full px-3 py-2 text-xs border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
                    <option value="Barista">Barista</option>
                    <option value="Head Barista">Head Barista</option>
                    <option value="Cashier">Kasir / Cashier</option>
                    <option value="Kitchen">Kitchen Staff</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalAddEmployee').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-neutral-500 hover:text-neutral-800">Batal</button>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-xs font-bold rounded-xl shadow">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Karyawan -->
<div id="modalEditEmployee" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-sm p-6 shadow-2xl relative">
        <h3 class="text-sm font-black text-neutral-900 uppercase tracking-wider mb-3">
            ✏️ Edit Data Karyawan
        </h3>

        <form id="mobileEditEmpForm" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">Nama Lengkap</label>
                <input type="text" name="name" id="mobileEditEmpName" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">Email</label>
                <input type="email" name="email" id="mobileEditEmpEmail" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-neutral-700">No. Telepon</label>
                <input type="text" name="phone_number" id="mobileEditEmpPhone" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none mt-1">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditEmployee').classList.add('hidden')" class="px-4 py-2 font-bold text-neutral-500 hover:text-neutral-800">Batal</button>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold rounded-xl shadow">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openMobileEditEmployee(emp) {
        document.getElementById('mobileEditEmpForm').action = '/web/owner/employees/' + emp.id;
        document.getElementById('mobileEditEmpName').value = emp.name || '';
        document.getElementById('mobileEditEmpEmail').value = emp.email || '';
        document.getElementById('mobileEditEmpPhone').value = emp.phone_number || '';
        document.getElementById('modalEditEmployee').classList.remove('hidden');
    }

    let isExpanded = false;
    const totalStaffCount = {{ $totalCount }};

    function toggleExpandEmployees() {
        isExpanded = !isExpanded;
        const extraItems = document.querySelectorAll('.extra-employee');
        const label = document.getElementById('toggleLabel');
        const badge = document.getElementById('badgeCounter');

        if (isExpanded) {
            extraItems.forEach(item => item.classList.remove('hidden'));
            label.innerHTML = 'Tampilkan Lebih Sedikit ▴';
            badge.innerText = `Semua ${totalStaffCount} Karyawan`;
        } else {
            extraItems.forEach(item => item.classList.add('hidden'));
            label.innerHTML = `Lihat Semua Karyawan (${totalStaffCount}) ➔`;
            badge.innerText = `4 dari ${totalStaffCount} Aktif`;
        }
    }

    // Instant Search
    document.getElementById('searchEmployee')?.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const toggleBtn = document.getElementById('toggleWrapper');
        const items = document.querySelectorAll('.employee-item');

        if (query.length > 0) {
            toggleBtn.style.display = 'none';
            items.forEach(item => {
                const name = item.getAttribute('data-name');
                if (name.includes(query)) {
                    item.classList.remove('hidden');
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        } else {
            toggleBtn.style.display = 'block';
            items.forEach((item, index) => {
                item.style.display = 'flex';
                if (!isExpanded && index >= 4) {
                    item.classList.add('hidden');
                } else {
                    item.classList.remove('hidden');
                }
            });
        }
    });

    function addNewEmployee() {
        const name = document.getElementById('newEmpName').value;
        const role = document.getElementById('newEmpRole').value;
        const container = document.getElementById('employeeListContainer');
        const toggleBtn = document.getElementById('toggleWrapper');

        const card = document.createElement('div');
        card.className = 'employee-item w-full py-2.5 px-4 bg-white/95 hover:bg-white rounded-full shadow-xs flex items-center justify-between transition-all duration-300';
        card.setAttribute('data-name', name.toLowerCase());
        card.innerHTML = `
            <div class="flex items-center space-x-2.5">
                <div class="w-7 h-7 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black flex items-center justify-center shrink-0">
                    ${name.charAt(0).toUpperCase()}
                </div>
                <div>
                    <span class="text-xs sm:text-[13px] font-bold text-neutral-900 tracking-wide block leading-tight">${name}</span>
                    <span class="text-[9px] text-neutral-400 font-medium block">${role}</span>
                </div>
            </div>
            <div class="flex items-center space-x-2 text-neutral-500">
                <button type="button" class="p-1 hover:text-amber-600"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                <button type="button" onclick="this.closest('.employee-item').remove()" class="p-1 hover:text-red-600"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
            </div>
        `;
        container.insertBefore(card, toggleBtn);
        document.getElementById('modalAddEmployee').classList.add('hidden');
        document.getElementById('newEmpName').value = '';
    }
</script>
@endsection