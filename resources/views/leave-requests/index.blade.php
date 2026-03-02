@extends('layouts.app')
@section('title', 'Riwayat Cuti')
@section('page-title', 'Riwayat Cuti')
@section('page-subtitle', 'Daftar semua pengajuan cuti')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-file-alt" style="color:var(--primary);margin-right:8px"></i>Pengajuan Cuti</div>
        <a href="{{ route('leave-requests.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Ajukan Cuti
        </a>
    </div>

    <!-- Filters -->
    <div style="padding:16px 24px;border-bottom:1px solid var(--border);background:#fafafa">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
            <div>
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);display:block;margin-bottom:4px">Status</label>
                <select name="status" class="form-control" style="width:170px;padding:8px 12px">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Atasan</option>
                    <option value="approved_by_manager" {{ request('status') === 'approved_by_manager' ? 'selected' : '' }}>Menunggu HRD</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);display:block;margin-bottom:4px">Jenis Cuti</label>
                <select name="leave_type_id" class="form-control" style="width:160px;padding:8px 12px">
                    <option value="">Semua Jenis</option>
                    @foreach($leaveTypes as $type)
                    <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);display:block;margin-bottom:4px">Tahun</label>
                <select name="year" class="form-control" style="width:100px;padding:8px 12px">
                    @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                    <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Reset</a>
        </form>
    </div>

    <div style="overflow-x:auto">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengajuan</th>
                    @if(auth()->user()->isHrd() || auth()->user()->isAdmin())
                    <th>Karyawan</th>
                    @endif
                    <th>Jenis Cuti</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Status</th>
                    <th>Diajukan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>
                        <div style="font-size:13px;font-weight:700;color:var(--primary)">{{ $req->request_number }}</div>
                    </td>
                    @if(auth()->user()->isHrd() || auth()->user()->isAdmin())
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <img src="{{ $req->user->avatar_url }}" class="avatar-sm avatar" alt="">
                            <div>
                                <div style="font-size:13px;font-weight:600">{{ $req->user->name }}</div>
                                <div style="font-size:11px;color:var(--text-muted)">{{ $req->user->department }}</div>
                            </div>
                        </div>
                    </td>
                    @endif
                    <td>
                        <div style="display:flex;align-items:center;gap:6px">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $req->leaveType->color }};display:inline-block"></span>
                            <span style="font-size:13px">{{ $req->leaveType->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px">
                        {{ $req->start_date->format('d M Y') }}<br>
                        <span style="color:var(--text-muted)">s/d {{ $req->end_date->format('d M Y') }}</span>
                    </td>
                    <td><span class="badge badge-blue">{{ $req->total_days }} hari</span></td>
                    <td><span class="badge badge-{{ $req->status_color }}">{{ $req->status_label }}</span></td>
                    <td style="font-size:12px;color:var(--text-muted)">{{ $req->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('leave-requests.show', $req) }}" class="btn btn-outline btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($req->isApproved())
                            <a href="{{ route('leave-requests.pdf', $req) }}" class="btn btn-sm" style="background:#fef3c7;color:#d97706" target="_blank">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:48px;color:var(--text-muted)">
                        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:12px;display:block;opacity:0.2"></i>
                        <div style="font-size:16px;font-weight:600">Belum ada pengajuan cuti</div>
                        <div style="font-size:14px;margin-top:4px">
                            <a href="{{ route('leave-requests.create') }}" style="color:var(--primary)">Ajukan cuti sekarang</a>
                        </div>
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
@endsection
