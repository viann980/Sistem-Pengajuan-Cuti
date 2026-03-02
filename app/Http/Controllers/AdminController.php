<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('hrd');
    }

    // Users
    public function users()
    {
        $users = User::with('manager')->latest()->paginate(20);
        $managers = User::whereIn('role', ['manager', 'admin'])->get();
        return view('admin.users', compact('users', 'managers'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:employee,manager,hrd,admin',
            'department' => 'nullable|string',
            'position' => 'nullable|string',
            'employee_id' => 'nullable|string|unique:users',
            'manager_id' => 'nullable|exists:users,id',
            'leave_quota' => 'required|integer|min:0|max:365',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'department' => $request->department,
            'position' => $request->position,
            'employee_id' => $request->employee_id,
            'phone' => $request->phone,
            'manager_id' => $request->manager_id,
            'leave_quota' => $request->leave_quota,
        ]);

        // Auto-create leave balances for all active leave types
        $leaveTypes = LeaveType::where('is_active', true)->get();
        foreach ($leaveTypes as $type) {
            LeaveBalance::create([
                'user_id' => $user->id,
                'leave_type_id' => $type->id,
                'year' => now()->year,
                'total_quota' => $user->leave_quota,
                'used_days' => 0,
                'pending_days' => 0,
            ]);
        }

        return back()->with('success', "Karyawan {$user->name} berhasil ditambahkan!");
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:employee,manager,hrd,admin',
            'department' => 'nullable|string',
            'position' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'leave_quota' => 'required|integer|min:0|max:365',
        ]);

        $user->update($request->only(['name', 'role', 'department', 'position', 'phone', 'manager_id', 'leave_quota']));
        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', "Data karyawan berhasil diperbarui!");
    }

    // Leave Types
    public function leaveTypes()
    {
        $leaveTypes = LeaveType::all();
        return view('admin.leave-types', compact('leaveTypes'));
    }

    public function storeLeaveType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:leave_types',
            'max_days' => 'required|integer|min:1',
            'color' => 'required|string',
        ]);

        $type = LeaveType::create($request->all());

        // Auto-create balance for all users
        $users = User::all();
        foreach ($users as $user) {
            LeaveBalance::firstOrCreate([
                'user_id' => $user->id,
                'leave_type_id' => $type->id,
                'year' => now()->year,
            ], [
                'total_quota' => $type->max_days,
                'used_days' => 0,
                'pending_days' => 0,
            ]);
        }

        return back()->with('success', 'Jenis cuti berhasil ditambahkan!');
    }

    public function reports()
    {
        $year = request('year', now()->year);

        $totalRequests = LeaveRequest::whereYear('created_at', $year)->count();
        $approvedRequests = LeaveRequest::whereYear('created_at', $year)->where('status', 'approved')->count();
        $rejectedRequests = LeaveRequest::whereYear('created_at', $year)->whereIn('status', ['rejected', 'rejected_by_manager'])->count();
        $pendingRequests = LeaveRequest::whereYear('created_at', $year)->whereIn('status', ['pending', 'approved_by_manager'])->count();

        $byDepartment = User::select('department')
            ->with(['leaveRequests' => function($q) use ($year) {
                $q->where('status', 'approved')->whereYear('created_at', $year);
            }])
            ->whereNotNull('department')
            ->get()
            ->groupBy('department')
            ->map(function($users, $dept) {
                return [
                    'department' => $dept,
                    'total_days' => $users->sum(fn($u) => $u->leaveRequests->sum('total_days')),
                    'count' => $users->sum(fn($u) => $u->leaveRequests->count()),
                ];
            });

        return view('admin.reports', compact('year', 'totalRequests', 'approvedRequests', 'rejectedRequests', 'pendingRequests', 'byDepartment'));
    }
}
