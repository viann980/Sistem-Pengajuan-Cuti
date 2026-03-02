<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $year = now()->year;

        // Get employees on leave today
        $onLeaveToday = LeaveRequest::with(['user', 'leaveType'])
            ->where('status', 'approved')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->get();

        // Leave balances for current user
        $leaveBalances = LeaveBalance::with('leaveType')
            ->where('user_id', $user->id)
            ->where('year', $year)
            ->get();

        // Recent leave requests
        if ($user->isHrd() || $user->isAdmin()) {
            $recentRequests = LeaveRequest::with(['user', 'leaveType'])
                ->latest()->take(10)->get();
            $pendingApprovals = LeaveRequest::with(['user', 'leaveType'])
                ->whereIn('status', ['pending', 'approved_by_manager'])
                ->latest()->get();
        } elseif ($user->isManager()) {
            $subordinateIds = $user->subordinates()->pluck('id');
            $recentRequests = LeaveRequest::with(['user', 'leaveType'])
                ->whereIn('user_id', $subordinateIds)
                ->latest()->take(10)->get();
            $pendingApprovals = LeaveRequest::with(['user', 'leaveType'])
                ->whereIn('user_id', $subordinateIds)
                ->where('status', 'pending')
                ->latest()->get();
        } else {
            $recentRequests = LeaveRequest::with(['user', 'leaveType'])
                ->where('user_id', $user->id)
                ->latest()->take(10)->get();
            $pendingApprovals = collect();
        }

        // Stats
        $stats = [
            'my_pending' => LeaveRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'approved_by_manager'])->count(),
            'my_approved_this_year' => LeaveRequest::where('user_id', $user->id)->where('status', 'approved')->whereYear('created_at', $year)->count(),
            'on_leave_today' => $onLeaveToday->count(),
            'pending_approvals' => $pendingApprovals->count(),
        ];

        // Calendar data - current month approvals
        $calendarLeaves = LeaveRequest::with(['user', 'leaveType'])
            ->where('status', 'approved')
            ->whereMonth('start_date', $today->month)
            ->whereYear('start_date', $today->year)
            ->orWhere(function($q) use ($today) {
                $q->where('status', 'approved')
                  ->whereMonth('end_date', $today->month)
                  ->whereYear('end_date', $today->year);
            })
            ->get();

        // Get leave types
        $leaveTypes = LeaveType::where('is_active', true)->get();

        return view('dashboard', compact(
            'onLeaveToday', 'leaveBalances', 'recentRequests',
            'pendingApprovals', 'stats', 'calendarLeaves', 'leaveTypes'
        ));
    }

    public function calendar(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $leaves = LeaveRequest::with(['user', 'leaveType'])
            ->where('status', 'approved')
            ->where(function($q) use ($month, $year) {
                $q->whereYear('start_date', $year)->whereMonth('start_date', $month)
                  ->orWhere(function($q2) use ($month, $year) {
                      $q2->whereYear('end_date', $year)->whereMonth('end_date', $month);
                  });
            })
            ->get()
            ->map(function ($leave) {
                return [
                    'id' => $leave->id,
                    'title' => $leave->user->name . ' - ' . $leave->leaveType->name,
                    'start' => $leave->start_date->format('Y-m-d'),
                    'end' => $leave->end_date->addDay()->format('Y-m-d'),
                    'color' => $leave->leaveType->color,
                    'user' => $leave->user->name,
                    'type' => $leave->leaveType->name,
                    'days' => $leave->total_days,
                ];
            });

        if ($request->ajax()) {
            return response()->json($leaves);
        }

        return view('calendar', compact('leaves', 'month', 'year'));
    }
}
