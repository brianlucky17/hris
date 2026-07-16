<?php

namespace App\Repositories\Contracts;

use App\Models\Payroll;
use Illuminate\Database\Eloquent\Collection;

interface PayrollRepositoryInterface
{
    public function find(string $id): ?Payroll;

    public function create(array $data): Payroll;

    public function update(string $id, array $data): bool;

    public function getEmployeePayrollHistory(string $employeeId): Collection;

    public function getPayrollPeriod(string $companyId, string $start, string $end): Collection;
}
