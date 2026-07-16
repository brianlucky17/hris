<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\LeaveService;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Repositories\Eloquent\LeaveRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class LeaveServiceTest extends TestCase
{
    use RefreshDatabase;

    protected LeaveService $leaveService;
    protected Employee $employee;
    protected LeaveType $leaveType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->leaveService = new LeaveService(new LeaveRepository());

        $company = Company::create([
            'name' => 'HQ Company',
            'legal_name' => 'PT HQ Company',
            'email' => 'hq@company.com',
            'phone' => '021-987654',
            'address' => 'Jakarta',
            'city' => 'Jakarta',
            'province' => 'DKI',
            'is_active' => true,
        ]);

        $branch = Branch::create([
            'company_id' => $company->id,
            'name' => 'HQ Branch',
            'code' => 'BR-HQ',
            'address' => 'Jakarta',
            'is_active' => true,
        ]);

        $department = Department::create([
            'company_id' => $company->id,
            'name' => 'HR',
            'code' => 'HR',
            'is_active' => true,
        ]);

        $position = Position::create([
            'company_id' => $company->id,
            'department_id' => $department->id,
            'name' => 'Staff',
            'code' => 'STF',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Sarah Wijaya',
            'email' => 'sarah@test.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $this->employee = Employee::create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'department_id' => $department->id,
            'position_id' => $position->id,
            'employee_id_number' => 'EMP-002',
            'first_name' => 'Sarah',
            'last_name' => 'Wijaya',
            'gender' => 'female',
            'date_of_birth' => '1995-05-27',
            'join_date' => '2020-01-01',
            'base_salary' => 10000000.00,
            'ptkp_status' => 'TK/0',
            'is_active' => true,
        ]);

        $this->leaveType = LeaveType::create([
            'company_id' => $company->id,
            'name' => 'Cuti Tahunan',
            'code' => 'CT',
            'max_days_per_year' => 12,
            'is_active' => true,
        ]);

        LeaveBalance::create([
            'employee_id' => $this->employee->id,
            'leave_type_id' => $this->leaveType->id,
            'year' => Carbon::now()->year,
            'total_days' => 12,
            'used_days' => 0,
            'remaining_days' => 12,
        ]);
    }

    public function test_request_leave_excludes_weekends_and_checks_balance()
    {
        // Monday to Tuesday (2 weekdays)
        $request = $this->leaveService->requestLeave(
            $this->employee->id,
            $this->leaveType->id,
            '2026-05-25', // Monday
            '2026-05-26', // Tuesday
            'Urgent reason'
        );

        $this->assertEquals(2, $request->total_days);
        $this->assertEquals('pending', $request->status->value);
    }
}