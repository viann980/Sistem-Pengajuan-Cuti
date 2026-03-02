@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Riwayat notifikasi sistem')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-bell" style="color:var(--warning);margin-right:8px"></i>Notifikasi</div>
        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-check-double"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @forelse($notifications as $notif)
    <div style="padding:16px 24px;border-bottom:1px solid var(--border);display:flex;align-items:flex-start;gap:14px;{{ !$notif->is_read ? 'background:#fffbeb;' : '' }}">
        <div style="width:40px;height:40px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;
            {{ $notif->type === 'success' ? 'background:#d1fae5;color:var(--success)' : ($notif->type === 'error' ? 'background:#fee2e2;color:var(--danger)' : ($notif->type === 'warning' ? 'background:#fef9c3;color:var(--warning)' : 'background:#dbeafe;color:var(--info)')) }}">
            <i class="fas {{ $notif->type === 'success' ? 'fa-check-circle' : ($notif->type === 'error' ? 'fa-times-circle' : ($notif->type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle')) }}"></i>
        </div>
        <div style="flex:1">
            <div style="font-size:14px;font-weight:{{ !$notif->is_read ? '700' : '500' }}">{{ $notif->title }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px">{{ $notif->message }}</div>
            <div style="display:flex;align-items:center;gap:12px;margin-top:8px">
                <span style="font-size:12px;color:var(--text-muted)"><i class="fas fa-clock"></i> {{ $notif->created_at->diffForHumans() }}</span>
                @if($notif->leaveRequest)
                <a href="{{ route('leave-requests.show', $notif->leaveRequest) }}" style="font-size:12px;color:var(--primary);font-weight:600">
                    Lihat Pengajuan →
                </a>
                @endif
            </div>
        </div>
        @if(!$notif->is_read)
        <div style="width:8px;height:8px;background:var(--primary);border-radius:50%;margin-top:6px;flex-shrink:0"></div>
        @endif
    </div>
    @empty
    <div style="padding:64px;text-align:center;color:var(--text-muted)">
        <i class="fas fa-bell-slash" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.2"></i>
        <div style="font-size:16px;font-weight:600">Belum ada notifikasi</div>
        <div style="font-size:14px;margin-top:4px">Notifikasi akan muncul di sini</div>
    </div>
    @endforelse

    @if($notifications->hasPages())
    <div style="padding:16px 24px">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
