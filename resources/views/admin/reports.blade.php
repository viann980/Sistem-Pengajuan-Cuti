@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Cuti')
@section('page-subtitle', 'Analitik dan laporan pengajuan cuti')

@section('content')
<!-- Year Filter -->
<div style="margin-bottom:20px">
    <form method="GET" style="display:flex;align-items:center;gap:12px">
        <label style="font-size:14px;font-weight:600">Tahun:</label>
        <select name="year" class="form-control" style="width:100px;padding:8px 12px" onchange="this.form.submit()">
            @for($y = date('Y'); $y >= date('Y') - 4; $y--)
            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </form>
</div>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom:20px">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
        <div>
            <div class="stat-value">{{ $totalRequests }}</div>
            <div class="stat-label">Total Pengajuan {{ $year }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $approvedRequests }}</div>
            <div class="stat-label">Disetujui</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
        <div>
            <div class="stat-value">{{ $rejectedRequests }}</div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $pendingRequests }}</div>
            <div class="stat-label">Menunggu Proses</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <!-- By Department -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-building" style="color:var(--primary);margin-right:8px"></i>Cuti per Departemen ({{ $year }})</div>
        </div>
        <div class="card-body" style="padding:0">
            @if($byDepartment->isEmpty())
            <div style="padding:32px;text-align:center;color:var(--text-muted)">Belum ada data</div>
            @else
            @foreach($byDepartment as $dept)
            <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                    <span style="font-weight:600;font-size:14px">{{ $dept['department'] }}</span>
                    <span style="font-size:13px;color:var(--text-muted)">{{ $dept['count'] }} pengajuan · <strong>{{ $dept['total_days'] }} hari</strong></span>
                </div>
                <div class="progress">
                    @php $maxDays = $byDepartment->max('total_days'); @endphp
                    <div class="progress-bar" style="width:{{ $maxDays > 0 ? round(($dept['total_days'] / $maxDays) * 100) : 0 }}%;background:var(--primary)"></div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>

    <!-- Approval Rate -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-chart-pie" style="color:var(--success);margin-right:8px"></i>Tingkat Persetujuan</div>
        </div>
        <div class="card-body">
            @if($totalRequests > 0)
            @php
            $approvalRate = round(($approvedRequests / $totalRequests) * 100);
            $rejectionRate = round(($rejectedRequests / $totalRequests) * 100);
            $pendingRate = 100 - $approvalRate - $rejectionRate;
            @endphp
            <div style="display:flex;flex-direction:column;gap:16px">
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                        <span style="font-size:13px;font-weight:600;color:var(--success)"><i class="fas fa-check-circle"></i> Disetujui</span>
                        <span style="font-size:13px;font-weight:700">{{ $approvalRate }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width:{{ $approvalRate }}%;background:var(--success)"></div>
                    </div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                        <span style="font-size:13px;font-weight:600;color:var(--danger)"><i class="fas fa-times-circle"></i> Ditolak</span>
                        <span style="font-size:13px;font-weight:700">{{ $rejectionRate }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width:{{ $rejectionRate }}%;background:var(--danger)"></div>
                    </div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                        <span style="font-size:13px;font-weight:600;color:var(--warning)"><i class="fas fa-clock"></i> Pending</span>
                        <span style="font-size:13px;font-weight:700">{{ $pendingRate }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width:{{ $pendingRate }}%;background:var(--warning)"></div>
                    </div>
                </div>
            </div>

            <div style="margin-top:24px;padding:16px;background:var(--bg);border-radius:12px;text-align:center">
                <div style="font-size:36px;font-weight:800;color:var(--primary)">{{ $approvalRate }}%</div>
                <div style="font-size:13px;color:var(--text-muted)">Tingkat Persetujuan Keseluruhan</div>
            </div>
            @else
            <div style="text-align:center;color:var(--text-muted);padding:32px">Belum ada data untuk tahun {{ $year }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
