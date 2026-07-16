<?php

namespace App\Services;

use App\Repositories\Contracts\LeaveRepositoryInterface;
use App\Models\LeaveRequest;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class LeaveService
{
    protected LeaveRepositoryInterface $leaveRepository;

    public function __construct(LeaveRepositoryInterface $leaveRepository)
    {
        $this->leaveRepository = $leaveRepository;
    }

    public function requestLeave(string $employeeId, string $leaveTypeId, string $startDate, string $endDate, string $reason): LeaveRequest
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        // Calculate days excluding weekends
        $totalDays = 0;
        $current = $start->copy();
        while ($current->lte($end)) {
            if (!$current->isWeekend()) {
                $totalDays++;
            }
            $current->addDay();
        }

        if ($totalDays <= 0) {
            throw new Exception("Pengajuan cuti tidak boleh hanya hari libur/akhir pekan.");
        }

        $balance = $this->leaveRepository->getBalance(
            $employeeId,
            $leaveTypeId,
            Carbon::now()->year
        );

        if (!$balance || $balance->remaining_days < $totalDays) {
            throw new Exception("Saldo cuti tidak mencukupi. Sisa saldo: " . ($balance->remaining_days ?? 0) . " hari.");
        }

        $employee = Employee::findOrFail($employeeId);

        return $this->leaveRepository->createRequest([
            'employee_id' => $employeeId,
            'company_id' => $employee->company_id,
            'leave_type_id' => $leaveTypeId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => $reason,
            'total_days' => $totalDays,
            'status' => 'pending',
        ]);
    }

    public function approveLeave(string $requestId, string $approvedBy): bool
    {
        $request = $this->leaveRepository->findRequest($requestId);
        if (!$request || $request->status !== 'pending') {
            return false;
        }

        $balance = $this->leaveRepository->getBalance(
            $request->employee_id,
            $request->leave_type_id,
            Carbon::parse($request->start_date)->year
        );

        if ($balance) {
            $balance->used_days += $request->total_days;
            $balance->remaining_days = $balance->total_days - $balance->used_days;
            $balance->save();
        }

        return $this->leaveRepository->updateRequest($requestId, [
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
        ]);
    }

    public function rejectLeave(string $requestId, string $approvedBy, string $reason): bool
    {
        return $this->leaveRepository->updateRequest($requestId, [
            'status' => 'rejected',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
            'notes' => $reason,
        ]);
    }

    public function getEmployeeRequests(string $employeeId): Collection
    {
        return $this->leaveRepository->getEmployeeRequests($employeeId);
    }
}