<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number', 'user_id', 'leave_type_id', 'start_date', 'end_date',
        'total_days', 'reason', 'attachment', 'status',
        'manager_notes', 'approved_by_manager', 'manager_approved_at',
        'hrd_notes', 'approved_by_hrd', 'hrd_approved_at',
        'emergency_contact', 'handover_to', 'handover_notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'manager_approved_at' => 'datetime',
        'hrd_approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function managerApprover()
    {
        return $this->belongsTo(User::class, 'approved_by_manager');
    }

    public function hrdApprover()
    {
        return $this->belongsTo(User::class, 'approved_by_hrd');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Atasan',
            'approved_by_manager' => 'Menunggu HRD',
            'approved' => 'Disetujui',
            'rejected_by_manager' => 'Ditolak Atasan',
            'rejected' => 'Ditolak HRD',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'approved_by_manager' => 'blue',
            'approved' => 'green',
            'rejected_by_manager', 'rejected' => 'red',
            default => 'gray',
        };
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'approved_by_manager']);
    }

    public function isRejected(): bool
    {
        return in_array($this->status, ['rejected_by_manager', 'rejected']);
    }

    public static function generateRequestNumber(): string
    {
        $prefix = 'CLR';
        $year = now()->format('Y');
        $month = now()->format('m');
        $count = static::whereYear('created_at', $year)->whereMonth('created_at', $month)->count() + 1;
        return "{$prefix}-{$year}{$month}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function calculateWorkingDays(): int
    {
        $start = $this->start_date->copy();
        $end = $this->end_date->copy();
        $days = 0;
        while ($start->lte($end)) {
            if (!$start->isWeekend()) {
                $days++;
            }
            $start->addDay();
        }
        return $days;
    }
}
