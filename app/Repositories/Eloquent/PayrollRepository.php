<?php

namespace App\Repositories\Eloquent;

use App\Models\Payroll;
use App\Repositories\Contracts\PayrollRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PayrollRepository implements PayrollRepositoryInterface
{
    public function find(string $id): ?Payroll
    {
        return Payroll::find($id);
    }

    public function create(array $data): Payroll
    {
        return Payroll::create($data);
    }

    public function update(string $id, array $data): bool
    {
        $payroll = $this->find($id);
        if ($payroll) {
            return $payroll->update($data);
        }
        return false;
    }

    public function getEmployeePayrollHistory(string $employeeId): Collection
    {
        return Payroll::where('employee_id', $employeeId)
            ->orderBy('period_start', 'desc')
            ->get();
    }

    public function getPayrollPeriod(string $companyId, string $start, string $end): Collection
    {
        return Payroll::where('company_id', $companyId)
            ->where('period_start', '>=', $start)
            ->where('period_end', '<=', $end)
            ->get();
    }
}
