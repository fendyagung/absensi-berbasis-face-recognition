@extends('layouts.web', [
    'title' => 'Data Karyawan Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Manajemen Data Karyawan',
    'pageSubheading' => 'Kelola daftar staf, registrasi biometrik wajah, dan status aktif karyawan'
])

@section('content')
<div class="space-y-5">

    <!-- Filter & Action Toolbar -->
    <div class="bg-white rounded-2xl p-4 border border-neutral-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="relative flex-1 min-w-[240px] max-w-md">
            <input type="text" id="webEmployeeSearch" placeholder="Cari nama atau email karyawan..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-neutral-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#F99C19]">
            <span class="absolute left-3.5 top-2.5 text-neutral-400">🔍</span>
        </div>

        <button type="button" onclick="document.getElementById('webModalAddEmployee').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white text-xs font-extrabold shadow-xs transition">
            + Tambah Karyawan Baru
        </button>
    </div>

    <!-- Employees Table -->
    <div class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-neutral-50 text-neutral-500 uppercase text-[10px] font-extrabold border-b border-neutral-200/70">
                    <tr>
                        <th class="px-5 py-3.5">Nama Karyawan</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">No. Telepon</th>
                        <th class="px-4 py-3.5">Divisi / Tipe</th>
                        <th class="px-4 py-3.5">Biometrik Wajah</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100" id="webEmployeeTableBody">
                    @foreach($employees as $emp)
                        <tr class="web-emp-row hover:bg-neutral-50/70 transition" data-search="{{ strtolower($emp['name'] . ' ' . $emp['email']) }}">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-800 font-extrabold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($emp['name'], 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-neutral-900">{{ $emp['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-neutral-600">{{ $emp['email'] }}</td>
                            <td class="px-4 py-3.5 text-neutral-600">{{ $emp['phone_number'] }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg bg-neutral-100 text-neutral-700 font-semibold text-[11px]">
                                    {{ $emp['division'] }} • {{ $emp['type'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($emp['has_face'])
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px]">Terdaftar</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-bold text-[10px]">Belum Scan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($emp['is_active'])
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-bold text-[10px]">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 font-bold text-[10px]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            onclick='openEditEmployeeModal(@json($emp))'
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-[10px]">
                                        ✏️ Edit
                                    </button>
                                    <form action="{{ route('web.owner.employees.toggle', $emp['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-neutral-100 hover:bg-neutral-200 text-neutral-700 font-bold text-[10px]">
                                            {{ $emp['is_active'] ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('web.owner.employees.delete', $emp['id']) }}" method="POST" onsubmit="return confirm('Hapus karyawan {{ $emp['name'] }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-[10px]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Karyawan -->
<div id="webModalAddEmployee" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-neutral-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-neutral-900">Tambah Karyawan Baru</h3>
            <button type="button" onclick="document.getElementById('webModalAddEmployee').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700">✕</button>
        </div>
        <form action="{{ route('web.owner.employees.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-neutral-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Contoh: Rian Saputra" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-xs focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-neutral-700 mb-1">Email</label>
                <input type="email" name="email" required placeholder="rian@carakita.com" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-xs focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-neutral-700 mb-1">No. Telepon</label>
                <input type="text" name="phone_number" placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-xs focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-neutral-700 mb-1">Password Awal</label>
                <input type="password" name="password" value="password123" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 text-xs focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('webModalAddEmployee').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-bold text-neutral-500 hover:bg-neutral-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white text-xs font-extrabold shadow-xs">Simpan Karyawan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Karyawan -->
<div id="webModalEditEmployee" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-neutral-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-neutral-900">Edit Data Karyawan</h3>
            <button type="button" onclick="document.getElementById('webModalEditEmployee').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700">✕</button>
        </div>
        <form id="formEditEmployee" method="POST" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="editEmpName" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Email</label>
                <input type="email" name="email" id="editEmpEmail" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">No. Telepon</label>
                <input type="text" name="phone_number" id="editEmpPhone" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Status Akun</label>
                <select name="is_active" id="editEmpActive" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Reset Password (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ubah password" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('webModalEditEmployee').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500 hover:bg-neutral-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditEmployeeModal(emp) {
        const form = document.getElementById('formEditEmployee');
        form.action = '/web/owner/employees/' + emp.id;
        document.getElementById('editEmpName').value = emp.name || '';
        document.getElementById('editEmpEmail').value = emp.email || '';
        document.getElementById('editEmpPhone').value = emp.phone_number && emp.phone_number !== '-' ? emp.phone_number : '';
        document.getElementById('editEmpActive').value = emp.is_active ? '1' : '0';
        document.getElementById('webModalEditEmployee').classList.remove('hidden');
    }

    document.getElementById('webEmployeeSearch')?.addEventListener('input', function (e) {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('.web-emp-row').forEach(row => {
            row.style.display = row.dataset.search.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
