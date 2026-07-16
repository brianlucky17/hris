<?php

namespace App\Repositories\Eloquent;

use App\Models\Employee;
use App\Repositories\Contracts\EmployeeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function all(): Collection
    {
        return Employee::all();
    }

    public function find(string $id): ?Employee
    {
        return Employee::find($id);
    }

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function update(string $id, array $data): bool
    {
        $employee = $this->find($id);
        if ($employee) {
            return $employee->update($data);
        }
        return false;
    }

    public function delete(string $id): bool
    {
        $employee = $this->find($id);
        if ($employee) {
            return $employee->delete();
        }
        return false;
    }

    public function findByEmployeeId(string $employeeId): ?Employee
    {
        return Employee::where('employee_id_number', $employeeId)->first();
    }

    public function getActiveEmployeesByCompany(string $companyId): Collection
    {
        return Employee::where('company_id', $companyId)->where('is_active', true)->get();
    }
}
