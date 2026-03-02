@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan')
@section('page-subtitle', $leaveRequest->request_number)

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <!-- Main Info -->
    <div>
        <!-- Header Card -->
        <div class="card" style="margin-bottom:20px">
            <div style="padding:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
                <div style="display:flex;align-items:center;gap:16px">
                    <img src="{{ $leaveRequest->user->avatar_url }}" style="width:64px;height:64px;border-radius:16px;object-fit:cover" alt="">
                    <div>
                        <div style="font-size:20px;font-weight:800">{{ $leaveRequest->user->name }}</div>
                        <div style="color:var(--text-muted);font-size:14px">{{ $leaveRequest->user->position }} · {{ $leaveRequest->user->department }}</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:4px">{{ $leaveRequest->request_number }}</div>
                    </div>
                </div>
                <div style="text-align:right">
                    <span class="badge badge-{{ $leaveRequest->status_color }}" style="font-size:14px;padding:8px 16px">
                        {{ $leaveRequest->status_label }}
                    </span>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:8px">Diajukan {{ $leaveRequest->created_at->diffForHumans() }}</div>
                </div>
            </div>

            <!-- Stats Row -->
            <div style="display:grid;grid-template-columns:repeat(4, 1fr);border-top:1px solid var(--border)">
                <div style="padding:16px;text-align:center;border-right:1px solid var(--border)">
                    <div style="font-size:22px;font-weight:800;color:var(--primary)">{{ $leaveRequest->total_days }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">Hari Kerja</div>
                </div>
                <div style="padding:16px;text-align:center;border-right:1px solid var(--border)">
                    <div style="font-size:14px;font-weight:700">{{ $leaveRequest->start_date->format('d M Y') }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">Tanggal Mulai</div>
                </div>
                <div style="padding:16px;text-align:center;border-right:1px solid var(--border)">
                    <div style="font-size:14px;font-weight:700">{{ $leaveRequest->end_date->format('d M Y') }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">Tanggal Akhir</div>
                </div>
                <div style="padding:16px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $leaveRequest->leaveType->color }};display:inline-block"></span>
                        <span style="font-size:14px;font-weight:700">{{ $leaveRequest->leaveType->name }}</span>
                    </div>
                    <div style="font-size:12px;color:var(--text-muted)">Jenis Cuti</div>
                </div>
            </div>
        </div>

        <!-- Detail -->
        <div class="card" style="margin-bottom:20px">
            <div class="card-header">
                <div class="card-title">Detail Pengajuan</div>
            </div>
            <div class="card-body">
                <div style="margin-bottom:16px">
                    <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Alasan Cuti</div>
                    <div style="font-size:15px;line-height:1.6;padding:12px 16px;background:#f8fafc;border-radius:10px;border-left:3px solid var(--primary)">{{ $leaveRequest->reason }}</div>
                </div>
                @if($leaveRequest->emergency_contact)
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                    <div>
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Kontak Darurat</div>
                        <div style="font-size:14px">{{ $leaveRequest->emergency_contact }}</div>
                    </div>
                    @if($leaveRequest->handover_to)
                    <div>
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Handover Ke</div>
                        <div style="font-size:14px">{{ $leaveRequest->handover_to }}</div>
                    </div>
                    @endif
                </div>
                @endif
                @if($leaveRequest->handover_notes)
                <div>
                    <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Catatan Handover</div>
                    <div style="font-size:14px;line-height:1.6">{{ $leaveRequest->handover_notes }}</div>
                </div>
                @endif
                @if($leaveRequest->attachment)
                <div style="margin-top:16px;padding:12px 16px;background:#f8fafc;border-radius:10px;display:flex;align-items:center;gap:10px">
                    <i class="fas fa-paperclip" style="color:var(--primary)"></i>
                    <a href="{{ asset('storage/' . $leaveRequest->attachment) }}" target="_blank" style="color:var(--primary);font-size:13px;font-weight:600">Lihat Lampiran</a>
                </div>
                @endif
            </div>
        </div>

        <!-- Actions for Manager/HRD -->
        @if(auth()->user()->isManager() && $leaveRequest->status === 'pending' && $leaveRequest->user->manager_id === auth()->id())
        <div class="card" style="margin-bottom:20px;border-top:3px solid var(--warning)">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-gavel" style="color:var(--warning);margin-right:8px"></i>Tindakan Atasan</div>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <form action="{{ route('leave-requests.approve', $leaveRequest) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan untuk karyawan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success" onclick="return confirm('Setujui pengajuan cuti ini?')">
                            <i class="fas fa-check"></i> Setujui Pengajuan
                        </button>
                    </form>
                    <form action="{{ route('leave-requests.reject', $leaveRequest) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Alasan Penolakan <span style="color:var(--danger)">*</span></label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Jelaskan alasan penolakan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak pengajuan cuti ini?')">
                            <i class="fas fa-times"></i> Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif

        @if(auth()->user()->isHrd() && $leaveRequest->status === 'approved_by_manager')
        <div class="card" style="margin-bottom:20px;border-top:3px solid var(--info)">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-gavel" style="color:var(--info);margin-right:8px"></i>Tindakan HRD</div>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <form action="{{ route('leave-requests.approve', $leaveRequest) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Catatan HRD (opsional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan dari HRD..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success" onclick="return confirm('Setujui final pengajuan cuti ini?')">
                            <i class="fas fa-check-double"></i> Setujui Final
                        </button>
                    </form>
                    <form action="{{ route('leave-requests.reject', $leaveRequest) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Alasan Penolakan <span style="color:var(--danger)">*</span></label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Jelaskan alasan penolakan HRD..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak pengajuan cuti ini?')">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif

        @if($leaveRequest->isApproved())
        <div style="background:linear-gradient(135deg, #d1fae5, #a7f3d0);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <div>
                <div style="font-size:16px;font-weight:700;color:#065f46"><i class="fas fa-check-circle" style="margin-right:8px"></i>Cuti Disetujui!</div>
                <div style="font-size:13px;color:#047857;margin-top:4px">Unduh surat cuti resmi Anda di bawah ini</div>
            </div>
            <a href="{{ route('leave-requests.pdf', $leaveRequest) }}" class="btn btn-success" target="_blank">
                <i class="fas fa-file-pdf"></i> Cetak Surat Cuti
            </a>
        </div>
        @endif
    </div>

    <!-- Timeline Sidebar -->
    <div>
        <div class="card">
            <div class="card-header">
                <div class="card-title" style="font-size:14px"><i class="fas fa-stream" style="color:var(--primary);margin-right:8px"></i>Status Persetujuan</div>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot success"></div>
                        <div>
                            <div style="font-size:13px;font-weight:700">Pengajuan Dikirim</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ $leaveRequest->created_at->format('d M Y H:i') }}</div>
                            <div style="font-size:12px;margin-top:4px">Oleh: <strong>{{ $leaveRequest->user->name }}</strong></div>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot {{ in_array($leaveRequest->status, ['approved_by_manager', 'approved']) ? 'success' : (in_array($leaveRequest->status, ['rejected_by_manager']) ? 'danger' : 'gray') }}"></div>
                        <div>
                            <div style="font-size:13px;font-weight:700">Review Atasan</div>
                            @if($leaveRequest->managerApprover)
                            <div style="font-size:12px;color:var(--text-muted)">{{ $leaveRequest->manager_approved_at->format('d M Y H:i') }}</div>
                            <div style="font-size:12px;margin-top:4px">Oleh: <strong>{{ $leaveRequest->managerApprover->name }}</strong></div>
                            @if($leaveRequest->manager_notes)
                            <div style="font-size:12px;background:#f8fafc;padding:8px;border-radius:8px;margin-top:6px;color:var(--text-muted)">
                                "{{ $leaveRequest->manager_notes }}"
                            </div>
                            @endif
                            <span class="badge {{ $leaveRequest->status === 'rejected_by_manager' ? 'badge-red' : 'badge-green' }}" style="margin-top:6px;font-size:11px">
                                {{ $leaveRequest->status === 'rejected_by_manager' ? 'Ditolak' : 'Disetujui' }}
                            </span>
                            @else
                            <div style="font-size:12px;color:var(--text-muted)">Menunggu persetujuan</div>
                            @endif
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot {{ $leaveRequest->status === 'approved' ? 'success' : ($leaveRequest->status === 'rejected' ? 'danger' : 'gray') }}"></div>
                        <div>
                            <div style="font-size:13px;font-weight:700">Review HRD</div>
                            @if($leaveRequest->hrdApprover)
                            <div style="font-size:12px;color:var(--text-muted)">{{ $leaveRequest->hrd_approved_at->format('d M Y H:i') }}</div>
                            <div style="font-size:12px;margin-top:4px">Oleh: <strong>{{ $leaveRequest->hrdApprover->name }}</strong></div>
                            @if($leaveRequest->hrd_notes)
                            <div style="font-size:12px;background:#f8fafc;padding:8px;border-radius:8px;margin-top:6px;color:var(--text-muted)">
                                "{{ $leaveRequest->hrd_notes }}"
                            </div>
                            @endif
                            <span class="badge {{ $leaveRequest->status === 'rejected' ? 'badge-red' : 'badge-green' }}" style="margin-top:6px;font-size:11px">
                                {{ $leaveRequest->status === 'rejected' ? 'Ditolak' : 'Disetujui' }}
                            </span>
                            @elseif(!in_array($leaveRequest->status, ['rejected_by_manager']))
                            <div style="font-size:12px;color:var(--text-muted)">
                                {{ $leaveRequest->status === 'approved_by_manager' ? 'Menunggu persetujuan HRD' : 'Belum diproses' }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:16px">
            <div class="card-header">
                <div class="card-title" style="font-size:14px">Aksi</div>
            </div>
            <div style="padding:16px;display:flex;flex-direction:column;gap:8px">
                <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary" style="justify-content:center">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                @if($leaveRequest->isApproved())
                <a href="{{ route('leave-requests.pdf', $leaveRequest) }}" class="btn btn-warning" style="justify-content:center" target="_blank">
                    <i class="fas fa-file-pdf"></i> Unduh Surat Cuti
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
