<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AttendanceService;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\OfficeLocation;
use App\Models\Attendance;
use App\Repositories\Eloquent\AttendanceRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class AttendanceServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AttendanceService $attendanceService;
    protected Company $company;
    protected Branch $branch;
    protected Department $department;
    protected Position $position;
    protected Employee $employee;
    protected OfficeLocation $officeLocation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attendanceService = new AttendanceService(new AttendanceRepository());

        $this->company = Company::create([
            'name' => 'HQ Company',
            'legal_name' => 'PT HQ Company',
            'email' => 'hq@company.com',
            'phone' => '021-987654',
            'address' => 'Jakarta, Indonesia',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'is_active' => true,
        ]);

        $this->branch = Branch::create([
            'company_id' => $this->company->id,
            'name' => 'HQ Branch',
            'code' => 'BR-HQ',
            'address' => 'Jakarta, Indonesia',
            'is_active' => true,
        ]);

        $this->department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Engineering',
            'code' => 'ENG',
            'is_active' => true,
        ]);

        $this->position = Position::create([
            'company_id' => $this->company->id,
            'department_id' => $this->department->id,
            'name' => 'Software Engineer',
            'code' => 'SWE',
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
            'company_id' => $this->company->id,
            'branch_id' => $this->branch->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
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

        $this->officeLocation = OfficeLocation::create([
            'branch_id' => $this->branch->id,
            'company_id' => $this->company->id,
            'name' => 'Office HQ',
            'address' => 'Kuningan',
            'latitude' => -6.238478,
            'longitude' => 106.822765,
            'radius_meters' => 100,
            'is_active' => true,
        ]);
    }

    public function test_clock_in_within_geofence_succeeds()
    {
        $attendance = $this->attendanceService->clockIn(
            $this->employee->id,
            $this->company->id,
            $this->branch->id,
            [
                'latitude' => -6.238478,
                'longitude' => 106.822765,
                'address' => 'Cyber Office Area',
                'device' => ['mocked' => false],
            ]
        );

        $this->assertInstanceOf(Attendance::class, $attendance);
        $this->assertEquals($this->officeLocation->id, $attendance->office_location_id);
    }
}