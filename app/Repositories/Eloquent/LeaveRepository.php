<?php

namespace App\Repositories\Eloquent;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Repositories\Contracts\LeaveRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LeaveRepository implements LeaveRepositoryInterface
{
    public function findRequest(string $id): ?LeaveRequest
    {
        return LeaveRequest::find($id);
    }

    public function createRequest(array $data): LeaveRequest
    {
        return LeaveRequest::create($data);
    }

    public function updateRequest(string $id, array $data): bool
    {
        $request = $this->findRequest($id);
        if ($request) {
            return $request->update($data);
        }
        return false;
    }

    public function getBalance(string $employeeId, string $leaveTypeId, int $year): ?LeaveBalance
    {
        return LeaveBalance::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->first();
    }

    public function getEmployeeRequests(string $employeeId): Collection
    {
        return LeaveRequest::where('employee_id', $employeeId)
            ->orderBy('start_date', 'desc')
            ->get();
    }
}
