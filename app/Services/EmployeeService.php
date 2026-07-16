<?php

namespace App\Services;

use App\Repositories\Contracts\EmployeeRepositoryInterface;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

class EmployeeService
{
    protected EmployeeRepositoryInterface $employeeRepository;

    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    public function getAllEmployees(): Collection
    {
        return $this->employeeRepository->all();
    }

    public function getEmployeeDetails(string $id): ?Employee
    {
        return $this->employeeRepository->find($id);
    }

    public function createEmployee(array $data): Employee
    {
        return $this->employeeRepository->create($data);
    }

    public function updateEmployee(string $id, array $data): bool
    {
        return $this->employeeRepository->update($id, $data);
    }

    public function terminateEmployee(string $id, string $resignDate): bool
    {
        return $this->employeeRepository->update($id, [
            'is_active' => false,
            'resign_date' => $resignDate,
        ]);
    }
}
