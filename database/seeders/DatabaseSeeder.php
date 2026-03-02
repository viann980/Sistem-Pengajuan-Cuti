<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Leave Types
        $leaveTypes = [
            ['name' => 'Cuti Tahunan', 'code' => 'CT', 'description' => 'Cuti tahunan reguler', 'max_days' => 12, 'color' => '#6366f1'],
            ['name' => 'Cuti Sakit', 'code' => 'CS', 'description' => 'Cuti karena sakit', 'max_days' => 14, 'color' => '#ef4444'],
            ['name' => 'Cuti Melahirkan', 'code' => 'CM', 'description' => 'Cuti melahirkan/persalinan', 'max_days' => 90, 'color' => '#ec4899'],
            ['name' => 'Cuti Penting', 'code' => 'CP', 'description' => 'Cuti untuk keperluan penting keluarga', 'max_days' => 5, 'color' => '#f59e0b'],
            ['name' => 'Cuti Bersama', 'code' => 'CB', 'description' => 'Cuti bersama nasional', 'max_days' => 10, 'color' => '#10b981'],
        ];

        foreach ($leaveTypes as $lt) {
            LeaveType::create($lt);
        }

        // Admin/HRD
        $admin = User::create([
            'name' => 'Admin HRD',
            'email' => 'admin@eleave.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department' => 'HRD',
            'position' => 'HR Manager',
            'employee_id' => 'EMP-001',
            'leave_quota' => 12,
        ]);

        $hrd = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'hrd@eleave.com',
            'password' => Hash::make('password'),
            'role' => 'hrd',
            'department' => 'HRD',
            'position' => 'HR Staff',
            'employee_id' => 'EMP-002',
            'leave_quota' => 12,
        ]);

        // Managers
        $manager1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'manager@eleave.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'department' => 'Engineering',
            'position' => 'Engineering Manager',
            'employee_id' => 'EMP-003',
            'manager_id' => $admin->id,
            'leave_quota' => 12,
        ]);

        $manager2 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'manager2@eleave.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'department' => 'Marketing',
            'position' => 'Marketing Manager',
            'employee_id' => 'EMP-004',
            'manager_id' => $admin->id,
            'leave_quota' => 12,
        ]);

        // Employees
        $employees = [
            ['name' => 'Andi Wijaya', 'email' => 'employee@eleave.com', 'department' => 'Engineering', 'position' => 'Backend Developer', 'employee_id' => 'EMP-005', 'manager_id' => $manager1->id],
            ['name' => 'Rini Susanti', 'email' => 'rini@eleave.com', 'department' => 'Engineering', 'position' => 'Frontend Developer', 'employee_id' => 'EMP-006', 'manager_id' => $manager1->id],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@eleave.com', 'department' => 'Marketing', 'position' => 'Digital Marketer', 'employee_id' => 'EMP-007', 'manager_id' => $manager2->id],
            ['name' => 'Maya Putri', 'email' => 'maya@eleave.com', 'department' => 'Marketing', 'position' => 'Content Creator', 'employee_id' => 'EMP-008', 'manager_id' => $manager2->id],
        ];

        $allUsers = [];
        foreach ($employees as $emp) {
            $user = User::create(array_merge($emp, [
                'password' => Hash::make('password'),
                'role' => 'employee',
                'leave_quota' => 12,
            ]));
            $allUsers[] = $user;
        }

        // Create leave balances for all users
        $year = now()->year;
        $allSystemUsers = User::all();
        $leaveTypeModels = LeaveType::all();

        foreach ($allSystemUsers as $user) {
            foreach ($leaveTypeModels as $lt) {
                LeaveBalance::create([
                    'user_id' => $user->id,
                    'leave_type_id' => $lt->id,
                    'year' => $year,
                    'total_quota' => $user->leave_quota,
                    'used_days' => 0,
                    'pending_days' => 0,
                ]);
            }
        }

        // Create sample leave requests
        $andiUser = User::where('email', 'employee@eleave.com')->first();
        $riniUser = User::where('email', 'rini@eleave.com')->first();
        $ctType = LeaveType::where('code', 'CT')->first();
        $csType = LeaveType::where('code', 'CS')->first();

        // Approved request (Andi - already on leave)
        $approvedReq = LeaveRequest::create([
            'request_number' => 'CLR-' . $year . '01-0001',
            'user_id' => $andiUser->id,
            'leave_type_id' => $ctType->id,
            'start_date' => Carbon::today()->subDays(1),
            'end_date' => Carbon::today()->addDays(2),
            'total_days' => 4,
            'reason' => 'Liburan keluarga ke Bali',
            'status' => 'approved',
            'approved_by_manager' => $manager1->id,
            'manager_approved_at' => now()->subDays(3),
            'approved_by_hrd' => $admin->id,
            'hrd_approved_at' => now()->subDays(2),
            'manager_notes' => 'Silakan, sudah ada handover.',
            'hrd_notes' => 'Disetujui.',
        ]);

        // Update balance for approved request
        $andiBalance = LeaveBalance::where('user_id', $andiUser->id)->where('leave_type_id', $ctType->id)->where('year', $year)->first();
        if ($andiBalance) {
            $andiBalance->update(['used_days' => 4]);
        }

        // Pending request (Rini)
        LeaveRequest::create([
            'request_number' => 'CLR-' . $year . '01-0002',
            'user_id' => $riniUser->id,
            'leave_type_id' => $csType->id,
            'start_date' => Carbon::today()->addDays(5),
            'end_date' => Carbon::today()->addDays(7),
            'total_days' => 3,
            'reason' => 'Kontrol dokter rutin dan istirahat',
            'status' => 'pending',
        ]);

        // Approved by manager, waiting HRD
        LeaveRequest::create([
            'request_number' => 'CLR-' . $year . '01-0003',
            'user_id' => $riniUser->id,
            'leave_type_id' => $ctType->id,
            'start_date' => Carbon::today()->addDays(10),
            'end_date' => Carbon::today()->addDays(12),
            'total_days' => 3,
            'reason' => 'Acara pernikahan saudara di luar kota',
            'status' => 'approved_by_manager',
            'approved_by_manager' => $manager1->id,
            'manager_approved_at' => now()->subDay(),
            'manager_notes' => 'Oke, ada handover ke Andi.',
        ]);
    }
}
