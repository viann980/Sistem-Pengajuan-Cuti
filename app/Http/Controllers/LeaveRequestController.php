<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\LeaveNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = LeaveRequest::with(['user', 'leaveType']);

        if (!$user->isHrd() && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->status) $query->where('status', $request->status);
        if ($request->leave_type_id) $query->where('leave_type_id', $request->leave_type_id);
        if ($request->year) $query->whereYear('start_date', $request->year);

        $requests = $query->latest()->paginate(15);
        $leaveTypes = LeaveType::where('is_active', true)->get();

        return view('leave-requests.index', compact('requests', 'leaveTypes'));
    }

    public function create()
    {
        $user = Auth::user();
        $leaveTypes = LeaveType::where('is_active', true)->get();
        $year = now()->year;
        $balances = LeaveBalance::with('leaveType')
            ->where('user_id', $user->id)
            ->where('year', $year)
            ->get()
            ->keyBy('leave_type_id');

        return view('leave-requests.create', compact('leaveTypes', 'balances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        // Calculate working days
        $days = 0;
        $current = $startDate->copy();
        while ($current->lte($endDate)) {
            if (!$current->isWeekend()) $days++;
            $current->addDay();
        }

        // Check balance
        $balance = LeaveBalance::where('user_id', $user->id)
            ->where('leave_type_id', $request->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if ($balance) {
            $remaining = $balance->total_quota - $balance->used_days - $balance->pending_days;
            if ($days > $remaining) {
                return back()->withErrors(['end_date' => "Kuota cuti tidak mencukupi. Sisa: {$remaining} hari, Dibutuhkan: {$days} hari"])->withInput();
            }
        }

        // Handle attachment
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave-attachments', 'public');
        }

        $leaveRequest = LeaveRequest::create([
            'request_number' => LeaveRequest::generateRequestNumber(),
            'user_id' => $user->id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $days,
            'reason' => $request->reason,
            'attachment' => $attachmentPath,
            'status' => 'pending',
            'emergency_contact' => $request->emergency_contact,
            'handover_to' => $request->handover_to,
            'handover_notes' => $request->handover_notes,
        ]);

        // Update pending balance
        if ($balance) {
            $balance->increment('pending_days', $days);
        }

        // Notify manager
        $manager = $user->manager;
        if ($manager) {
            LeaveNotification::create([
                'user_id' => $manager->id,
                'leave_request_id' => $leaveRequest->id,
                'title' => 'Pengajuan Cuti Baru',
                'message' => "{$user->name} mengajukan cuti selama {$days} hari ({$startDate->format('d M Y')} - {$endDate->format('d M Y')})",
                'type' => 'info',
            ]);
        }

        return redirect()->route('leave-requests.show', $leaveRequest)
            ->with('success', 'Pengajuan cuti berhasil dikirim!');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $user = Auth::user();
        if (!$user->isHrd() && !$user->isAdmin() && $leaveRequest->user_id !== $user->id) {
            if (!($user->isManager() && $leaveRequest->user->manager_id === $user->id)) {
                abort(403);
            }
        }

        return view('leave-requests.show', compact('leaveRequest'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        $user = Auth::user();
        $request->validate(['notes' => 'nullable|string']);

        if ($leaveRequest->status === 'pending' && $user->isManager()) {
            // Check if this manager is the direct manager of the requester
            if ($leaveRequest->user->manager_id !== $user->id && !$user->isAdmin()) {
                abort(403, 'Anda bukan atasan langsung dari karyawan ini.');
            }

            $leaveRequest->update([
                'status' => 'approved_by_manager',
                'manager_notes' => $request->notes,
                'approved_by_manager' => $user->id,
                'manager_approved_at' => now(),
            ]);

            // Notify HRD
            $hrds = User::where('role', 'hrd')->get();
            foreach ($hrds as $hrd) {
                LeaveNotification::create([
                    'user_id' => $hrd->id,
                    'leave_request_id' => $leaveRequest->id,
                    'title' => 'Pengajuan Cuti Menunggu Persetujuan HRD',
                    'message' => "{$leaveRequest->user->name} mengajukan cuti, telah disetujui oleh atasan. Menunggu persetujuan HRD.",
                    'type' => 'warning',
                ]);
            }

            // Notify employee
            LeaveNotification::create([
                'user_id' => $leaveRequest->user_id,
                'leave_request_id' => $leaveRequest->id,
                'title' => 'Pengajuan Cuti Disetujui Atasan',
                'message' => "Pengajuan cuti #{$leaveRequest->request_number} telah disetujui oleh atasan Anda. Menunggu persetujuan HRD.",
                'type' => 'success',
            ]);

            return back()->with('success', 'Pengajuan cuti berhasil disetujui!');
        }

        if ($leaveRequest->status === 'approved_by_manager' && $user->isHrd()) {
            $leaveRequest->update([
                'status' => 'approved',
                'hrd_notes' => $request->notes,
                'approved_by_hrd' => $user->id,
                'hrd_approved_at' => now(),
            ]);

            // Update balance: remove from pending, add to used
            $balance = LeaveBalance::where('user_id', $leaveRequest->user_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('year', $leaveRequest->start_date->year)
                ->first();

            if ($balance) {
                $balance->decrement('pending_days', $leaveRequest->total_days);
                $balance->increment('used_days', $leaveRequest->total_days);
            }

            // Notify employee
            LeaveNotification::create([
                'user_id' => $leaveRequest->user_id,
                'leave_request_id' => $leaveRequest->id,
                'title' => '✅ Pengajuan Cuti Disetujui',
                'message' => "Pengajuan cuti #{$leaveRequest->request_number} telah disetujui penuh. Selamat berlibur!",
                'type' => 'success',
            ]);

            return back()->with('success', 'Pengajuan cuti berhasil disetujui oleh HRD!');
        }

        return back()->with('error', 'Tidak dapat memproses persetujuan ini.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $user = Auth::user();
        $request->validate(['notes' => 'required|string|min:5']);

        if ($leaveRequest->status === 'pending' && $user->isManager()) {
            $leaveRequest->update([
                'status' => 'rejected_by_manager',
                'manager_notes' => $request->notes,
                'approved_by_manager' => $user->id,
                'manager_approved_at' => now(),
            ]);
        } elseif ($leaveRequest->status === 'approved_by_manager' && $user->isHrd()) {
            $leaveRequest->update([
                'status' => 'rejected',
                'hrd_notes' => $request->notes,
                'approved_by_hrd' => $user->id,
                'hrd_approved_at' => now(),
            ]);
        } else {
            return back()->with('error', 'Tidak dapat memproses penolakan ini.');
        }

        // Restore pending balance
        $balance = LeaveBalance::where('user_id', $leaveRequest->user_id)
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', $leaveRequest->start_date->year)
            ->first();

        if ($balance && $balance->pending_days >= $leaveRequest->total_days) {
            $balance->decrement('pending_days', $leaveRequest->total_days);
        }

        LeaveNotification::create([
            'user_id' => $leaveRequest->user_id,
            'leave_request_id' => $leaveRequest->id,
            'title' => '❌ Pengajuan Cuti Ditolak',
            'message' => "Pengajuan cuti #{$leaveRequest->request_number} ditolak. Alasan: {$request->notes}",
            'type' => 'error',
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil ditolak.');
    }

    public function downloadPdf(LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->status !== 'approved') {
            abort(403, 'Surat cuti hanya dapat diunduh untuk pengajuan yang sudah disetujui.');
        }

        $user = Auth::user();
        if ($leaveRequest->user_id !== $user->id && !$user->isHrd() && !$user->isAdmin()) {
            abort(403);
        }

        $html = view('leave-requests.pdf', compact('leaveRequest'))->render();

        // Use simple HTML-to-PDF approach without external libraries
        return response($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'inline; filename="surat-cuti-' . $leaveRequest->request_number . '.html"',
        ]);
    }

    public function pendingApprovals(Request $request)
    {
        $user = Auth::user();

        if ($user->isHrd() || $user->isAdmin()) {
            $requests = LeaveRequest::with(['user', 'leaveType'])
                ->whereIn('status', ['pending', 'approved_by_manager'])
                ->latest()->paginate(15);
        } elseif ($user->isManager()) {
            $subordinateIds = $user->subordinates()->pluck('id');
            $requests = LeaveRequest::with(['user', 'leaveType'])
                ->whereIn('user_id', $subordinateIds)
                ->where('status', 'pending')
                ->latest()->paginate(15);
        } else {
            abort(403);
        }

        return view('leave-requests.approvals', compact('requests'));
    }
}
