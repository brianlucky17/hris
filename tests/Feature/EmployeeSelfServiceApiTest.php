<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\LeaveType;
use App\Models\OfficeLocation;
use App\Models\LeaveBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class EmployeeSelfServiceApiTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected Branch $branch;
    protected Employee $employee;
    protected User $user;
    protected LeaveType $leaveType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name' => 'PT Metro Mandala Persada',
            'legal_name' => 'PT Metro Mandala Persada Tbk',
            'email' => 'mmp@company.com',
            'phone' => '021-123456',
            'address' => 'Jakarta',
            'city' => 'Jakarta',
            'province' => 'DKI',
            'is_active' => true,
        ]);

        $this->branch = Branch::create([
            'company_id' => $this->company->id,
            'name' => 'Jakarta HQ',
            'code' => 'JKT-HQ',
            'address' => 'Jakarta',
            'is_active' => true,
        ]);

        $department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Engineering',
            'code' => 'ENG',
            'is_active' => true,
        ]);

        $position = Position::create([
            'company_id' => $this->company->id,
            'department_id' => $department->id,
            'name' => 'Software Engineer',
            'code' => 'SWE',
            'is_active' => true,
        ]);

        $this->user = User::create([
            'name' => 'Sarah Wijaya',
            'email' => 'sarah@test.com',
            'password' => bcrypt('password'),
            'is_active' => true,
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
        ]);

        $this->employee = Employee::create([
            'user_id' => $this->user->id,
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'department_id' => $department->id,
            'position_id' => $position->id,
            'employee_id_number' => 'EMP-001',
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
            'company_id' => $this->company->id,
            'name' => 'Cuti Tahunan',
            'code' => 'AL',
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

        OfficeLocation::create([
            'branch_id' => $this->branch->id,
            'company_id' => $this->company->id,
            'name' => 'Office HQ',
            'address' => 'Jakarta',
            'latitude' => -6.238478,
            'longitude' => 106.822765,
            'radius_meters' => 150,
            'is_active' => true,
        ]);
    }

    public function test_api_login_returns_token()
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'sarah@test.com',
            'password' => 'password',
            'device_name' => 'iPhone 15 Pro',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_api_profile_requires_authentication()
    {
        $response = $this->getJson('/api/auth/profile');
        $response->assertStatus(401);
    }
}