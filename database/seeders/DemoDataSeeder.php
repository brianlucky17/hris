<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\LeaveType;
use App\Models\OfficeLocation;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use App\Enums\Gender;
use App\Enums\EmploymentStatus;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    /**
     * Run database seeds.
     */
    public function run(): void
    {
        // 1. Create Demo Company
        $company = Company::create([
            'name' => 'PT Metro Mandala Persada',
            'legal_name' => 'PT Metro Mandala Persada Tbk',
            'email' => 'info@solusiteknologi.co.id',
            'phone' => '021-888999',
            'address' => 'Gedung Cyber, Lt 5, Kuningan',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'is_active' => true,
        ]);

        // 2. Create Branches
        $hqBranch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Kantor Pusat Jakarta',
            'code' => 'JKT-HQ',
            'address' => 'Gedung Cyber, Lt 5, Kuningan',
            'is_active' => true,
        ]);

        $bdgBranch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Bandung Development Center',
            'code' => 'BDG-DEV',
            'address' => 'Dago Heights No. 12',
            'is_active' => true,
        ]);

        // 3. Create Office Locations
        $jakartaOffice = OfficeLocation::create([
            'branch_id' => $hqBranch->id,
            'company_id' => $company->id,
            'name' => 'Cyber Office Area',
            'address' => 'Kuningan Barat, Mampang Prapatan',
            'latitude' => -6.238478,
            'longitude' => 106.822765,
            'radius_meters' => 100,
            'is_active' => true,
        ]);

        // 4. Create Attendance Settings
        AttendanceSetting::create([
            'company_id' => $company->id,
            'branch_id' => $hqBranch->id,
            'work_start_time' => '08:00:00',
            'work_end_time' => '17:00:00',
            'late_tolerance_minutes' => 15,
        ]);

        AttendanceSetting::create([
            'company_id' => $company->id,
            'branch_id' => $bdgBranch->id,
            'work_start_time' => '09:00:00',
            'work_end_time' => '18:00:00',
            'late_tolerance_minutes' => 15,
        ]);

        // 5. Create Departments
        $engDept = Department::create([
            'company_id' => $company->id,
            'name' => 'Engineering',
            'code' => 'ENG',
            'is_active' => true,
        ]);

        $hrDept = Department::create([
            'company_id' => $company->id,
            'name' => 'Human Resources',
            'code' => 'HRD',
            'is_active' => true,
        ]);

        // 6. Create Positions
        $managerPos = Position::create([
            'company_id' => $company->id,
            'department_id' => $hrDept->id,
            'name' => 'HR Manager',
            'code' => 'HR-MGR',
            'is_active' => true,
        ]);

        $devPos = Position::create([
            'company_id' => $company->id,
            'department_id' => $engDept->id,
            'name' => 'Software Engineer',
            'code' => 'SW-ENG',
            'is_active' => true,
        ]);

        // 7. Create Leave Types
        $annualLeave = LeaveType::create([
            'company_id' => $company->id,
            'name' => 'Cuti Tahunan Pribadi',
            'code' => 'CT-PRB',
            'max_days_per_year' => 12,
            'is_active' => true,
        ]);

        // 8. Call RolePermissionSeeder
        $this->call(RolePermissionSeeder::class);

        // 9. Create Users and Employees
        // Super Admin User
        $superUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@hris.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $superUser->assignRole('super_admin');

        // HR Manager User
        $hrUser = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@hris.com',
            'password' => bcrypt('password'),
            'is_active' => true,
            'company_id' => $company->id,
            'branch_id' => $hqBranch->id,
        ]);
        $hrUser->assignRole('hr_manager');

        $hrEmployee = Employee::create([
            'user_id' => $hrUser->id,
            'company_id' => $company->id,
            'branch_id' => $hqBranch->id,
            'department_id' => $hrDept->id,
            'position_id' => $managerPos->id,
            'employee_id_number' => 'EMP-001',
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'gender' => Gender::Male,
            'date_of_birth' => '1985-05-15',
            'join_date' => '2018-01-01',
            'base_salary' => 15000000.00,
            'ptkp_status' => 'K/1',
            'is_active' => true,
        ]);

        // Employee Sarah
        $sarahUser = User::create([
            'name' => 'Sarah Wijaya',
            'email' => 'sarah@solusiteknologi.co.id',
            'password' => bcrypt('password'),
            'is_active' => true,
            'company_id' => $company->id,
            'branch_id' => $hqBranch->id,
        ]);
        $sarahUser->assignRole('employee');

        $sarahEmployee = Employee::create([
            'user_id' => $sarahUser->id,
            'company_id' => $company->id,
            'branch_id' => $hqBranch->id,
            'department_id' => $engDept->id,
            'position_id' => $devPos->id,
            'employee_id_number' => 'EMP-002',
            'first_name' => 'Sarah',
            'last_name' => 'Wijaya',
            'gender' => Gender::Female,
            'date_of_birth' => '1995-05-27',
            'join_date' => '2020-06-01',
            'base_salary' => 10000000.00,
            'ptkp_status' => 'TK/0',
            'is_active' => true,
        ]);

        // Seed Leave Balances for Sarah
        LeaveBalance::create([
            'employee_id' => $sarahEmployee->id,
            'leave_type_id' => $annualLeave->id,
            'year' => Carbon::now()->year,
            'total_days' => 12,
            'used_days' => 0,
            'remaining_days' => 12,
        ]);
    }
}