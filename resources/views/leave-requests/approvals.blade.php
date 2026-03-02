@extends('layouts.app')
@section('title', 'Persetujuan Cuti')
@section('page-title', 'Persetujuan Cuti')
@section('page-subtitle', 'Daftar pengajuan yang memerlukan tindakan Anda')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-clipboard-check" style="color:var(--warning);margin-right:8px"></i>Menunggu Persetujuan</div>
        <span class="badge badge-yellow">{{ $requests->total() }} pengajuan</span>
    </div>

    <div style="overflow-x:auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>No. Pengajuan</th>
                    <th>Jenis Cuti</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Status</th>
                    <th>Pengajuan</th>
                    <th>Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <img src="{{ $req->user->avatar_url }}" class="avatar" alt="">
                            <div>
                                <div style="font-size:14px;font-weight:600">{{ $req->user->name }}</div>
                                <div style="font-size:12px;color:var(--text-muted)">{{ $req->user->department }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:700;color:var(--primary)">{{ $req->request_number }}</div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:6px">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $req->leaveType->color }};display:inline-block"></span>
                            {{ $req->leaveType->name }}
                        </div>
                    </td>
                    <td style="font-size:13px">
                        {{ $req->start_date->format('d M Y') }} - {{ $req->end_date->format('d M Y') }}
                    </td>
                    <td><span class="badge badge-blue">{{ $req->total_days }} hari</span></td>
                    <td><span class="badge badge-{{ $req->status_color }}">{{ $req->status_label }}</span></td>
                    <td style="font-size:12px;color:var(--text-muted)">{{ $req->created_at->diffForHumans() }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('leave-requests.show', $req) }}" class="btn btn-outline btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            @if(($req->status === 'pending' && auth()->user()->isManager() && $req->user->manager_id === auth()->id()) ||
                                ($req->status === 'approved_by_manager' && auth()->user()->isHrd()))
                            <button class="btn btn-success btn-sm" onclick="quickApprove({{ $req->id }}, '{{ $req->request_number }}')">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="quickReject({{ $req->id }}, '{{ $req->request_number }}')">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:48px;color:var(--text-muted)">
                        <i class="fas fa-check-circle" style="font-size:48px;display:block;margin-bottom:12px;color:var(--success);opacity:0.4"></i>
                        <div style="font-size:16px;font-weight:600">Semua pengajuan telah diproses</div>
                        <div style="font-size:14px">Tidak ada pengajuan yang menunggu persetujuan</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($requests->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border)">
        {{ $requests->links() }}
    </div>
    @endif
</div>

<!-- Approve Modal -->
<div class="modal-overlay" id="approve-modal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title"><i class="fas fa-check-circle" style="color:var(--success);margin-right:8px"></i>Setujui Pengajuan</div>
            <button class="modal-close" onclick="closeModal('approve-modal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="approve-form" method="POST">
            @csrf
            <div class="modal-body">
                <p style="margin-bottom:16px;color:var(--text-muted)">Anda akan menyetujui pengajuan <strong id="approve-req-num"></strong></p>
                <div class="form-group">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('approve-modal')">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Setujui</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal-overlay" id="reject-modal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title"><i class="fas fa-times-circle" style="color:var(--danger);margin-right:8px"></i>Tolak Pengajuan</div>
            <button class="modal-close" onclick="closeModal('reject-modal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="reject-form" method="POST">
            @csrf
            <div class="modal-body">
                <p style="margin-bottom:16px;color:var(--text-muted)">Anda akan menolak pengajuan <strong id="reject-req-num"></strong></p>
                <div class="form-group">
                    <label class="form-label">Alasan Penolakan <span style="color:var(--danger)">*</span></label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Jelaskan alasan penolakan..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('reject-modal')">Batal</button>
                <button type="submit" class="btn btn-danger"><i class="fas fa-times"></i> Tolak</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function quickApprove(id, num) {
    document.getElementById('approve-req-num').textContent = num;
    document.getElementById('approve-form').action = `/leave-requests/${id}/approve`;
    document.getElementById('approve-modal').classList.add('show');
}

function quickReject(id, num) {
    document.getElementById('reject-req-num').textContent = num;
    document.getElementById('reject-form').action = `/leave-requests/${id}/reject`;
    document.getElementById('reject-modal').classList.add('show');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}

document.querySelectorAll('.modal-overlay').forEach(m => {
    m.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('show');
    });
});
</script>
@endpush
@endsection
