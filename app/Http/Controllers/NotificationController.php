<?php

namespace App\Http\Controllers;

use App\Models\LeaveNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = LeaveNotification::with('leaveRequest')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        LeaveNotification::where('user_id', Auth::id())->update(['is_read' => true]);

        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        LeaveNotification::where('user_id', Auth::id())->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    public function unreadCount()
    {
        return response()->json(['count' => Auth::user()->unreadNotificationsCount()]);
    }
}
