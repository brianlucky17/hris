<?php
use Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Province;
use App\Models\City;
use App\Models\Umk;
use App\Models\Position;
use App\Models\SalaryComponent;
use App\Models\SalaryTemplate;
use App\Models\SalaryTemplateComponent;
use App\Models\TaxProfile;
use App\Models\BpjsRate;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;
24: class InitialHrisSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void
{
// Reset cached roles and permissions
app()['cache']->forget('spatie.permission.cache');
34:         // Seed company and branch master data
$province = Province::firstOrCreate(['name' => 'DKI Jakarta']);
$city = City::firstOrCreate([
'province_id' => $province->id,
'name' => 'Jakarta Selatan',
], [
'latitude' => -6.2297,
'longitude' => 106.6894,
]);
44:         Umk::firstOrCreate([
'province_id' => $province->id,
'year' => Carbon::now()->year,
], [
'amount' => 5050000,
]);
51:         $company = Company::firstOrCreate([
'code' => 'MMP',
], [
'branch_id' => $branch->id,
'nik' => '1001001',
'fullname' => 'Manager User',
'position' => 'Manager',
'department' => 'Management',
'join_date' => Carbon::now()->subYears(3),
'type' => 'PKWTT',
'bank_account' => '1234567890',
'bank_name' => 'BCA',
'ptkp_status' => 'K/1',
'basic_salary' => 10000000,
'supervisor_id' => null,
]
);
272:         Employee::firstOrCreate(
['user_id' => $employeeUser->id],
[
'user_id' => $employeeUser->id,
'company_id' => $company->id,
'branch_id' => $branch->id,
'nik' => '1001002',
'fullname' => 'Karyawan Contoh',
'position' => 'Staff',
'department' => 'Operations',
'join_date' => Carbon::now()->subYears(1),
'type' => 'PKWTT',
'bank_account' => '0987654321',
'bank_name' => 'BCA',
'ptkp_status' => 'TK/0',
'basic_salary' => 5000000,
'supervisor_id' => $managerUser->id,
]
);
292:         $employee = Employee::where('user_id', $employeeUser->id)->first();
294:         TaxProfile::firstOrCreate([
'employee_id' => $employee->id,
], [
'marital_status' => 'TK',
'dependents' => 0,
'has_npwp' => false,
'ptkp_category' => 'TK/0',
]);
303:         $this->command->info('HRIS seeder completed successfully!');
}
}
307: 