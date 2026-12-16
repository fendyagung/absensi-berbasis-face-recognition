@extends('layouts.web', [
    'title' => 'Jadwal Shift PDF Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Manajemen Jadwal Shift PDF',
    'pageSubheading' => 'Unggah dan bagikan file jadwal shift resmi untuk tim Bar dan Kitchen'
])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Upload Form -->
    <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs h-fit">
        <h2 class="text-sm font-extrabold text-neutral-900 mb-1">Unggah Jadwal Shift Baru</h2>
        <p class="text-xs text-neutral-500 mb-4">File PDF yang diunggah otomatis tersedia di dashboard staf.</p>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('owner.schedule.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Judul Jadwal</label>
                <input type="text" name="title" placeholder="Contoh: Jadwal Shift Bar & Kitchen"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Periode</label>
                <input type="text" name="period" value="{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM Y') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Catatan Singkat (Opsional)</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Pergantian shift opening dan closing minggu ini..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">File PDF (Maks. 5MB)</label>
                <input type="file" name="schedule_pdf" accept=".pdf,application/pdf" required
                       class="w-full px-3 py-2 rounded-xl border border-dashed border-amber-400 bg-amber-50/40 text-xs">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs transition">
                📤 Upload & Bagikan Jadwal PDF
            </button>
        </form>
    </div>

    <!-- Uploaded Schedules List -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-neutral-900">Arsip Jadwal Shift Tersimpan</h2>
                <p class="text-xs text-neutral-500">Total {{ $schedules->count() }} jadwal shift</p>
            </div>
        </div>

        @if($schedules->isEmpty())
            <div class="p-10 text-center text-xs text-neutral-400">
                Belum ada jadwal PDF yang diunggah. Silakan upload jadwal shift di panel kiri.
            </div>
        @else
            <div class="divide-y divide-neutral-100">
                @foreach($schedules as $sch)
                    <div class="p-5 flex flex-wrap items-center justify-between gap-4 hover:bg-neutral-50/70 transition">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-extrabold shrink-0">
                                📄
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-neutral-900">{{ $sch['title'] }}</p>
                                <p class="text-[11px] text-neutral-500">
                                    Periode: <strong>{{ $sch['period'] }}</strong> • File: {{ $sch['original_name'] }}
                                </p>
                                @if(!empty($sch['notes']))
                                    <p class="text-xs text-neutral-600 mt-1">{{ $sch['notes'] }}</p>
                                @endif
                                <p class="text-[10px] text-neutral-400 mt-1">Diunggah: {{ $sch['created_at'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button"
                                    onclick='openEditScheduleModal(@json($sch))'
                                    class="px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition">
                                Edit
                            </button>
                            <a href="{{ route('schedules.download', $sch['id']) }}"
                               class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                                📥 Unduh PDF
                            </a>
                            <form action="{{ route('owner.schedule.delete', $sch['id']) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div id="webModalEditSchedule" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-neutral-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-neutral-900">Edit Jadwal Shift</h3>
            <button type="button" onclick="document.getElementById('webModalEditSchedule').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700">✕</button>
        </div>
        <form id="formEditSchedule" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Judul Jadwal</label>
                <input type="text" name="title" id="editSchTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Periode</label>
                <input type="text" name="period" id="editSchPeriod" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Catatan</label>
                <textarea name="notes" id="editSchNotes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Ganti File PDF (Opsional)</label>
                <input type="file" name="schedule_pdf" accept=".pdf,application/pdf" class="w-full px-3 py-2 rounded-xl border border-dashed border-amber-400 bg-amber-50/40 text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('webModalEditSchedule').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500 hover:bg-neutral-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditScheduleModal(sch) {
        document.getElementById('formEditSchedule').action = '/owner/schedule/' + sch.id;
        document.getElementById('editSchTitle').value = sch.title || '';
        document.getElementById('editSchPeriod').value = sch.period && sch.period !== '-' ? sch.period : '';
        document.getElementById('editSchNotes').value = sch.notes || '';
        document.getElementById('webModalEditSchedule').classList.remove('hidden');
    }
</script>
@endpush
