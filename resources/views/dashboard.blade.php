@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan sistem pengajuan cuti')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $stats['my_pending'] }}</div>
            <div class="stat-label">Pengajuan Menunggu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['my_approved_this_year'] }}</div>
            <div class="stat-label">Cuti Disetujui ({{ date('Y') }})</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-user-clock"></i></div>
        <div>
            <div class="stat-value">{{ $stats['on_leave_today'] }}</div>
            <div class="stat-label">Sedang Cuti Hari Ini</div>
        </div>
    </div>
    @if(auth()->user()->isManager() || auth()->user()->isHrd())
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
        <div>
            <div class="stat-value">{{ $stats['pending_approvals'] }}</div>
            <div class="stat-label">Menunggu Persetujuan</div>
        </div>
    </div>
    @endif
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px">
    <!-- Calendar -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-calendar-alt" style="color:var(--primary);margin-right:8px"></i>Kalender Cuti Bulan Ini</div>
            <a href="{{ route('calendar') }}" class="btn btn-outline btn-sm">Lihat Penuh</a>
        </div>
        <div class="card-body" style="padding:16px">
            <div id="dashboard-calendar"></div>
        </div>
    </div>

    <!-- Leave Balance -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-wallet" style="color:var(--success);margin-right:8px"></i>Saldo Cuti Saya</div>
            <span class="badge badge-gray">{{ date('Y') }}</span>
        </div>
        <div class="card-body" style="padding:0">
            @forelse($leaveBalances as $balance)
            <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $balance->leaveType->color }};display:inline-block"></span>
                        <span style="font-size:13px;font-weight:600">{{ $balance->leaveType->name }}</span>
                    </div>
                    <span style="font-size:13px;color:var(--text-muted)">
                        <strong style="color:{{ $balance->remaining > 3 ? 'var(--success)' : 'var(--danger)' }}">{{ $balance->remaining }}</strong>/{{ $balance->total_quota }}
                    </span>
                </div>
                <div class="progress">
                    @php $pct = $balance->total_quota > 0 ? round(($balance->used_days / $balance->total_quota) * 100) : 0; @endphp
                    <div class="progress-bar" style="width:{{ $pct }}%;background:{{ $balance->leaveType->color }}"></div>
                </div>
                <div style="display:flex;gap:12px;margin-top:6px;font-size:11px;color:var(--text-muted)">
                    <span>Terpakai: <strong>{{ $balance->used_days }}</strong></span>
                    <span>Pending: <strong style="color:var(--warning)">{{ $balance->pending_days }}</strong></span>
                    <span>Sisa: <strong style="color:var(--success)">{{ $balance->remaining }}</strong></span>
                </div>
            </div>
            @empty
            <div style="padding:24px;text-align:center;color:var(--text-muted)">
                <i class="fas fa-inbox" style="font-size:32px;margin-bottom:8px;display:block"></i>
                Tidak ada data saldo cuti
            </div>
            @endforelse
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <!-- On Leave Today -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-umbrella-beach" style="color:var(--warning);margin-right:8px"></i>Sedang Cuti Hari Ini</div>
            <span class="badge badge-yellow">{{ $onLeaveToday->count() }} orang</span>
        </div>
        @if($onLeaveToday->isEmpty())
        <div style="padding:32px;text-align:center;color:var(--text-muted)">
            <i class="fas fa-users" style="font-size:32px;margin-bottom:8px;display:block;opacity:0.3"></i>
            <p>Tidak ada karyawan yang cuti hari ini</p>
        </div>
        @else
        <div style="overflow-y:auto;max-height:300px">
            @foreach($onLeaveToday as $leave)
            <div style="display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid var(--border)">
                <img src="{{ $leave->user->avatar_url }}" class="avatar" alt="">
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:600">{{ $leave->user->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $leave->user->department }} · {{ $leave->leaveType->name }}</div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:12px;color:var(--text-muted)">s/d {{ $leave->end_date->format('d M') }}</div>
                    <span class="badge badge-green">{{ $leave->total_days }} hari</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Recent Requests / Pending Approvals -->
    <div class="card">
        <div class="card-header">
            @if(auth()->user()->isManager() || auth()->user()->isHrd())
            <div class="card-title"><i class="fas fa-inbox" style="color:var(--info);margin-right:8px"></i>Menunggu Persetujuan</div>
            <a href="{{ route('leave-requests.approvals') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
            @else
            <div class="card-title"><i class="fas fa-history" style="color:var(--info);margin-right:8px"></i>Pengajuan Terbaru</div>
            <a href="{{ route('leave-requests.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
            @endif
        </div>
        @if(($pendingApprovals ?? $recentRequests)->isEmpty())
        <div style="padding:32px;text-align:center;color:var(--text-muted)">
            <i class="fas fa-check-circle" style="font-size:32px;margin-bottom:8px;display:block;color:var(--success);opacity:0.5"></i>
            <p>Tidak ada pengajuan yang perlu ditindaklanjuti</p>
        </div>
        @else
        <div style="overflow-y:auto;max-height:300px">
            @foreach(($pendingApprovals ?? $recentRequests)->take(6) as $req)
            <a href="{{ route('leave-requests.show', $req) }}" style="display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid var(--border);text-decoration:none;color:inherit;transition:background 0.2s" class="hover-bg">
                <img src="{{ $req->user->avatar_url }}" class="avatar" alt="">
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:600">{{ $req->user->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $req->leaveType->name }} · {{ $req->total_days }} hari</div>
                </div>
                <span class="badge badge-{{ $req->status_color }}">{{ $req->status_label }}</span>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap">
    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajukan Cuti Baru
    </a>
    <a href="{{ route('calendar') }}" class="btn btn-secondary">
        <i class="fas fa-calendar-alt"></i> Lihat Kalender
    </a>
    <a href="{{ route('leave-requests.index') }}" class="btn btn-outline">
        <i class="fas fa-list"></i> Semua Pengajuan
    </a>
</div>

@push('styles')
<style>
    #dashboard-calendar { font-size: 12px; }
    .fc-toolbar-title { font-size: 14px !important; font-weight: 700 !important; }
    .fc-button { font-size: 12px !important; padding: 4px 10px !important; }
    .fc-daygrid-event { font-size: 10px !important; }
    a.hover-bg:hover { background: #f8fafc !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('dashboard-calendar');
    var rawEvents = <?php echo json_encode($calendarLeaves->map(function($l) {
        return [
            'title' => $l->user->name,
            'start' => $l->start_date->format('Y-m-d'),
            'end' => $l->end_date->copy()->addDay()->format('Y-m-d'),
            'color' => $l->leaveType->color,
        ];
    })->values()->toArray()); ?>;

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: { left: 'prev', center: 'title', right: 'next' },
        height: 340,
        events: rawEvents,
        eventDisplay: 'block',
    });
    calendar.render();
});
</script>
@endpush
@endsection
