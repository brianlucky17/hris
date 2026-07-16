<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Repositories\Contracts\PayrollRepositoryInterface;
use Carbon\Carbon;
use Exception;

class PayrollService
{
    protected PayrollRepositoryInterface $repository;

    public function __construct(PayrollRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function generatePayroll(string $employeeId, int $month, int $year): Payroll
    {
        $employee = Employee::findOrFail($employeeId);
        
        // Calculate dates
        $periodStart = Carbon::create($year, $month, 1)->toDateString();
        $periodEnd = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();
        $periodName = Carbon::create($year, $month, 1)->translatedFormat('F Y');

        // Check if payroll already exists for this period
        $existing = Payroll::where('employee_id', $employeeId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();
        if ($existing) {
            throw new Exception("Payroll untuk karyawan ini pada periode tersebut sudah ada.");
        }

        $basicSalary = $employee->base_salary;

        // BPJS Rates & Caps
        $config = config('hris.bpjs');
        
        // BPJS Kesehatan
        $bpjsKesSalary = min($basicSalary, $config['kesehatan']['max_salary'] ?? 12000000);
        $bpjsKesEmployee = $bpjsKesSalary * ($config['kesehatan']['employee_rate'] ?? 1.0) / 100;
        $bpjsKesEmployer = $bpjsKesSalary * ($config['kesehatan']['employer_rate'] ?? 4.0) / 100;

        // BPJS Ketenagakerjaan JHT
        $jhtEmployee = $basicSalary * ($config['ketenagakerjaan']['jht']['employee_rate'] ?? 2.0) / 100;
        $jhtEmployer = $basicSalary * ($config['ketenagakerjaan']['jht']['employer_rate'] ?? 3.7) / 100;

        // BPJS Ketenagakerjaan JP
        $jpSalary = min($basicSalary, $config['ketenagakerjaan']['jp']['max_salary'] ?? 10043800);
        $jpEmployee = $jpSalary * ($config['ketenagakerjaan']['jp']['employee_rate'] ?? 1.0) / 100;
        $jpEmployer = $jpSalary * ($config['ketenagakerjaan']['jp']['employer_rate'] ?? 2.0) / 100;

        // JKK and JKM (Employer only)
        $jkkEmployer = $basicSalary * ($config['ketenagakerjaan']['jkk']['employer_rate'] ?? 0.24) / 100;
        $jkmEmployer = $basicSalary * ($config['ketenagakerjaan']['jkm']['employer_rate'] ?? 0.3) / 100;

        // Sum allowances and deductions
        $totalAllowances = 0;
        $totalDeductions = $bpjsKesEmployee + $jhtEmployee + $jpEmployee;

        // Simple PPh21 TER Calculation (simulated based on gross salary)
        $grossSalary = $basicSalary + $totalAllowances;
        $taxRate = 0.05; // Default 5% for simplicity or map using PTKP status
        if ($grossSalary < 5400000) {
            $taxRate = 0.0;
        } elseif ($grossSalary < 10000000) {
            $taxRate = 0.02;
        } elseif ($grossSalary < 15000000) {
            $taxRate = 0.05;
        } else {
            $taxRate = 0.10;
        }
        $pph21 = ($grossSalary - $jhtEmployee - $jpEmployee) * $taxRate;
        $pph21 = max(0, $pph21);
        
        $totalDeductions += $pph21;

        $netSalary = $grossSalary - $totalDeductions;

        // Create Payroll Record
        $payroll = $this->repository->create([
            'employee_id' => $employeeId,
            'company_id' => $employee->company_id,
            'month' => $month,
            'year' => $year,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'period_name' => $periodName,
            'basic_salary' => $basicSalary,
            'allowances_amount' => $totalAllowances,
            'deductions_amount' => $totalDeductions,
            'net_salary' => $netSalary,
            'status' => 'approved',
        ]);

        // Create Details
        PayrollDetail::create([
            'payroll_id' => $payroll->id,
            'type' => 'earning',
            'name' => 'Gaji Pokok',
            'amount' => $basicSalary,
        ]);

        PayrollDetail::create([
            'payroll_id' => $payroll->id,
            'type' => 'deduction',
            'name' => 'BPJS Kesehatan',
            'amount' => $bpjsKesEmployee,
        ]);

        PayrollDetail::create([
            'payroll_id' => $payroll->id,
            'type' => 'deduction',
            'name' => 'BPJS JHT',
            'amount' => $jhtEmployee,
        ]);

        PayrollDetail::create([
            'payroll_id' => $payroll->id,
            'type' => 'deduction',
            'name' => 'BPJS JP',
            'amount' => $jpEmployee,
        ]);

        PayrollDetail::create([
            'payroll_id' => $payroll->id,
            'type' => 'deduction',
            'name' => 'PPh21',
            'amount' => $pph21,
        ]);

        return $payroll;
    }
}