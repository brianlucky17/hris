<?php

namespace App\Observers;

use App\Models\LeaveRequest;
use App\Services\LeaveService;
use App\Enums\ApprovalStatus;

class LeaveRequestObserver
{
    protected LeaveService $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    /**
     * Handle the LeaveRequest "updated" event.
     */
    public function updated(LeaveRequest $leaveRequest): void
    {
        // If status changed from pending to approved
        if ($leaveRequest->wasChanged('status') && 
            $leaveRequest->status === ApprovalStatus::Approved && 
            $leaveRequest->getOriginal('status') === ApprovalStatus::Pending) {
            
            // Bypass the repository checking if it's pending since it's already updated in DB.
            // But we must deduct the balance!
            
            $year = \Carbon\Carbon::parse($leaveRequest->start_date)->year;
            $balance = \App\Models\LeaveBalance::where('employee_id', $leaveRequest->employee_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('year', $year)
                ->first();

            if ($balance) {
                if ($balance->hasSufficientBalance($leaveRequest->total_days)) {
                    $balance->used_days += $leaveRequest->total_days;
                    $balance->recalculate();
                }
            }
            
            // Note: Since we are in the updated event, the status is already 'approved' in the DB.
            // If approved_by is missing, set it to the currently authenticated user
            if (!$leaveRequest->approved_by && auth()->check()) {
                // Using update quietly to prevent infinite loops
                $leaveRequest->updateQuietly([
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);
            }
        }
    }
}
