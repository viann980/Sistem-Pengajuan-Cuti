<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'department',
        'position', 'employee_id', 'phone', 'avatar',
        'manager_id', 'leave_quota',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaveNotifications()
    {
        return $this->hasMany(LeaveNotification::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManager(): bool { return in_array($this->role, ['manager', 'admin']); }
    public function isHrd(): bool { return in_array($this->role, ['hrd', 'admin']); }

    public function getRemainingLeave($leaveTypeId, $year = null): int
    {
        $year = $year ?? now()->year;
        $balance = $this->leaveBalances()->where('leave_type_id', $leaveTypeId)->where('year', $year)->first();
        if (!$balance) return 0;
        return $balance->total_quota - $balance->used_days - $balance->pending_days;
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) return asset('storage/' . $this->avatar);
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=6366f1&color=fff&size=128";
    }

    public function unreadNotificationsCount(): int
    {
        return $this->leaveNotifications()->where('is_read', false)->count();
    }
}
