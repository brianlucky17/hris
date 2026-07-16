<?php

namespace App\Repositories\Contracts;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

interface EmployeeRepositoryInterface
{
    public function all(): Collection;

    public function find(string $id): ?Employee;

    public function create(array $data): Employee;

    public function update(string $id, array $data): bool;

    public function delete(string $id): bool;

    public function findByEmployeeId(string $employeeId): ?Employee;

    public function getActiveEmployeesByCompany(string $companyId): Collection;
}
