@extends('layouts.web', [
    'title' => 'Catatan Operasional Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Catatan & Pengumuman Operasional',
    'pageSubheading' => 'Komunikasi internal shift, stok kedai, dan pengumuman untuk seluruh karyawan'
])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Create Note Form -->
    <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-neutral-200/80 shadow-xs h-fit">
        <h2 class="text-sm font-extrabold text-neutral-900 mb-1">Buat Catatan / Pengumuman</h2>
        <p class="text-xs text-neutral-500 mb-4">Catatan akan langsung tampil di halaman Catatan staf.</p>

        <form action="{{ route('owner.notes.store') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Judul Catatan</label>
                <input type="text" name="title" required placeholder="Contoh: Pengumuman Shift Akhir Pekan"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Kategori</label>
                <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    <option value="pengumuman">Pengumuman Owner</option>
                    <option value="operasional">Operasional Kedai</option>
                    <option value="shift">Serah Terima Shift</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Isi Catatan</label>
                <textarea name="content" rows="4" required placeholder="Tulis instruksi atau catatan operasional..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs transition">
                + Simpan Catatan
            </button>
        </form>
    </div>

    <!-- Notes Feed -->
    <div class="lg:col-span-8 space-y-4">
        @forelse($notes as $note)
            <div class="bg-white rounded-2xl p-5 border border-neutral-200/80 shadow-xs">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase
                                {{ $note['category'] === 'pengumuman' ? 'bg-amber-100 text-amber-800' : ($note['category'] === 'shift' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                                {{ $note['category'] }}
                            </span>
                            <span class="text-[11px] font-bold text-neutral-500">
                                Oleh {{ $note['author_name'] }} ({{ strtoupper($note['author_role']) }}) • {{ $note['created_at'] }}
                            </span>
                        </div>
                        <h3 class="text-sm font-extrabold text-neutral-900">{{ $note['title'] }}</h3>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button"
                                onclick='openEditNoteModal(@json($note))'
                                class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold transition">
                            Edit
                        </button>
                        <form action="{{ route('owner.notes.delete', $note['id']) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">{{ $note['content'] }}</p>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 border border-neutral-200/80 text-center text-xs text-neutral-400">
                Belum ada catatan operasional.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Edit Catatan -->
<div id="webModalEditNote" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl border border-neutral-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-neutral-900">Edit Catatan Operasional</h3>
            <button type="button" onclick="document.getElementById('webModalEditNote').classList.add('hidden')" class="text-neutral-400 hover:text-neutral-700">✕</button>
        </div>
        <form id="formEditNote" method="POST" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Judul Catatan</label>
                <input type="text" name="title" id="editNoteTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Kategori</label>
                <select name="category" id="editNoteCategory" class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none">
                    <option value="pengumuman">Pengumuman Owner</option>
                    <option value="operasional">Operasional Kedai</option>
                    <option value="shift">Serah Terima Shift</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-neutral-700 mb-1">Isi Catatan</label>
                <textarea name="content" id="editNoteContent" rows="4" required class="w-full px-3.5 py-2.5 rounded-xl border border-neutral-300 focus:ring-2 focus:ring-[#F99C19] focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('webModalEditNote').classList.add('hidden')" class="px-4 py-2 rounded-xl font-bold text-neutral-500 hover:bg-neutral-100">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#F99C19] hover:bg-[#E28608] text-white font-extrabold shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditNoteModal(note) {
        document.getElementById('formEditNote').action = '/owner/notes/' + note.id;
        document.getElementById('editNoteTitle').value = note.title || '';
        document.getElementById('editNoteCategory').value = note.category || 'operasional';
        document.getElementById('editNoteContent').value = note.content || '';
        document.getElementById('webModalEditNote').classList.remove('hidden');
    }
</script>
@endpush
