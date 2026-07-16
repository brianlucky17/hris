<?php

namespace App\Repositories\Contracts;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use Illuminate\Database\Eloquent\Collection;

interface LeaveRepositoryInterface
{
    public function findRequest(string $id): ?LeaveRequest;

    public function createRequest(array $data): LeaveRequest;

    public function updateRequest(string $id, array $data): bool;

    public function getBalance(string $employeeId, string $leaveTypeId, int $year): ?LeaveBalance;

    public function getEmployeeRequests(string $employeeId): Collection;
}
