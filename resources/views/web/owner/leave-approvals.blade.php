@extends('layouts.web', [
    'title' => 'Approval Izin & Cuti Web - Coffee Carakita',
    'activeRole' => 'owner',
    'pageHeading' => 'Approval Pengajuan Izin & Cuti',
    'pageSubheading' => 'Tinjau dan setujui pengajuan izin, sakit, maupun cuti karyawan'
])

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-2xl border border-neutral-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-neutral-900">Daftar Pengajuan Karyawan</h2>
                <p class="text-xs text-neutral-500">Total {{ $leaves->count() }} pengajuan tercatat</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-neutral-50 text-neutral-500 uppercase text-[10px] font-extrabold border-b border-neutral-200/70">
                    <tr>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-4 py-3.5">Jenis</th>
                        <th class="px-4 py-3.5">Periode Tanggal</th>
                        <th class="px-4 py-3.5">Alasan / Keterangan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach($leaves as $leave)
                        <tr class="hover:bg-neutral-50/70 transition">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-neutral-900">{{ $leave['name'] }}</p>
                                <p class="text-[10px] text-neutral-400">{{ $leave['email'] }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 font-bold text-[11px] uppercase">
                                    {{ $leave['type'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-neutral-700 font-medium">
                                {{ $leave['start_date'] }} — {{ $leave['end_date'] }}
                            </td>
                            <td class="px-4 py-3.5 text-neutral-600 max-w-xs">{{ $leave['reason'] }}</td>
                            <td class="px-4 py-3.5">
                                <span class="leave-status-badge px-2.5 py-1 rounded-full text-[10px] font-bold
                                    {{ $leave['status'] === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($leave['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $leave['status'] === 'approved' ? 'Disetujui' : ($leave['status'] === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if(!empty($leave['is_db']) && $leave['status'] === 'pending')
                                    <div class="inline-flex items-center gap-1.5">
                                        <form action="{{ route('web.owner.leave', $leave['id']) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold">Setujui</button>
                                        </form>
                                        <form action="{{ route('web.owner.leave', $leave['id']) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-[11px] font-bold">Tolak</button>
                                        </form>
                                    </div>
                                @elseif($leave['status'] === 'pending')
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="demoLeaveDecision(this, 'approved')" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold">Setujui</button>
                                        <button type="button" onclick="demoLeaveDecision(this, 'rejected')" class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-[11px] font-bold">Tolak</button>
                                    </div>
                                @else
                                    <span class="text-[11px] text-neutral-400 font-semibold">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function demoLeaveDecision(btn, decision) {
        const row = btn.closest('tr');
        const badge = row.querySelector('.leave-status-badge');
        if (decision === 'approved') {
            badge.className = 'leave-status-badge px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700';
            badge.textContent = 'Disetujui';
        } else {
            badge.className = 'leave-status-badge px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-700';
            badge.textContent = 'Ditolak';
        }
        btn.parentElement.innerHTML = '<span class="text-[11px] text-neutral-400 font-semibold">Selesai</span>';
    }
</script>
@endpush
