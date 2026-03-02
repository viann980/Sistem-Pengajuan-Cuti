@extends('layouts.app')
@section('title', 'Kalender Cuti')
@section('page-title', 'Kalender Cuti')
@section('page-subtitle', 'Jadwal cuti seluruh karyawan')

@section('content')
<div style="display:grid;grid-template-columns:3fr 1fr;gap:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-calendar-alt" style="color:var(--primary);margin-right:8px"></i>Kalender Cuti Tim</div>
            <div style="display:flex;gap:8px">
                <a href="{{ route('leave-requests.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajukan Cuti</a>
            </div>
        </div>
        <div class="card-body">
            <div id="main-calendar"></div>
        </div>
    </div>

    <div>
        <!-- Today's Leaves -->
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <div class="card-title" style="font-size:14px"><i class="fas fa-sun" style="color:var(--warning);margin-right:8px"></i>Cuti Hari Ini</div>
                <span class="badge badge-yellow">{{ \App\Models\LeaveRequest::where('status','approved')->where('start_date','<=',today())->where('end_date','>=',today())->count() }}</span>
            </div>
            @php
            $todayLeaves = \App\Models\LeaveRequest::with(['user','leaveType'])->where('status','approved')->where('start_date','<=',today())->where('end_date','>=',today())->get();
            @endphp
            @if($todayLeaves->isEmpty())
            <div style="padding:20px;text-align:center;color:var(--text-muted);font-size:13px">
                Tidak ada karyawan yang cuti hari ini
            </div>
            @else
            @foreach($todayLeaves as $leave)
            <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px">
                <img src="{{ $leave->user->avatar_url }}" class="avatar-sm avatar" alt="">
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:600">{{ $leave->user->name }}</div>
                    <div style="font-size:11px;color:var(--text-muted)">s/d {{ $leave->end_date->format('d M') }}</div>
                </div>
                <span style="width:8px;height:8px;border-radius:50%;background:{{ $leave->leaveType->color }};flex-shrink:0"></span>
            </div>
            @endforeach
            @endif
        </div>

        <!-- Legend -->
        <div class="card">
            <div class="card-header">
                <div class="card-title" style="font-size:14px"><i class="fas fa-tags" style="color:var(--text-muted);margin-right:8px"></i>Keterangan</div>
            </div>
            <div style="padding:16px;display:flex;flex-direction:column;gap:10px">
                @foreach(\App\Models\LeaveType::where('is_active',true)->get() as $type)
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="width:14px;height:14px;border-radius:4px;background:{{ $type->color }};flex-shrink:0"></span>
                    <span style="font-size:13px">{{ $type->name }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Monthly Stats -->
        <div class="card" style="margin-top:16px">
            <div class="card-header">
                <div class="card-title" style="font-size:14px"><i class="fas fa-chart-bar" style="color:var(--info);margin-right:8px"></i>Statistik Bulan Ini</div>
            </div>
            <div style="padding:16px">
                @php
                $monthLeaves = \App\Models\LeaveRequest::where('status','approved')
                    ->whereMonth('start_date', now()->month)->whereYear('start_date', now()->year)->count();
                $totalDays = \App\Models\LeaveRequest::where('status','approved')
                    ->whereMonth('start_date', now()->month)->whereYear('start_date', now()->year)->sum('total_days');
                @endphp
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div style="text-align:center;padding:12px;background:var(--primary-light);border-radius:10px">
                        <div style="font-size:24px;font-weight:800;color:var(--primary)">{{ $monthLeaves }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">Pengajuan</div>
                    </div>
                    <div style="text-align:center;padding:12px;background:#d1fae5;border-radius:10px">
                        <div style="font-size:24px;font-weight:800;color:var(--success)">{{ $totalDays }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">Total Hari</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
#main-calendar .fc-toolbar-title { font-size: 16px !important; font-weight: 700 !important; }
.fc-event { cursor: pointer !important; border-radius: 6px !important; }
.fc-daygrid-event { padding: 2px 6px !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const events = @json($leaves);

    const calendar = new FullCalendar.Calendar(document.getElementById('main-calendar'), {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listMonth' },
        height: 700,
        events: events,
        eventDisplay: 'block',
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            alert(`${info.event.extendedProps.user}\n${info.event.extendedProps.type}\n${info.event.extendedProps.days} hari`);
        },
        eventDidMount: function(info) {
            info.el.title = `${info.event.extendedProps.user} - ${info.event.extendedProps.type} (${info.event.extendedProps.days} hari)`;
        },
    });

    calendar.render();
});
</script>
@endpush
@endsection
