<?php

namespace App\Observers;

use App\Models\Employee;
use App\Models\EmployeeHistory;
use Illuminate\Support\Facades\Auth;

class EmployeeObserver
{
    /**
     * Handle the Employee "creating" event.
     */
    public function creating(Employee $employee): void
    {
        // Auto-generate employee_id_number if empty
        if (empty($employee->employee_id_number)) {
            $companyCode = $employee->company ? strtoupper(substr($employee->company->name, 0, 3)) : 'EMP';
            $year = date('Y');
            
            // Get last employee count for suffix
            $count = Employee::where('company_id', $employee->company_id)->count() + 1;
            $suffix = str_pad($count, 4, '0', STR_PAD_LEFT);
            
            $employee->employee_id_number = "{$companyCode}-{$year}-{$suffix}";
        }
    }

    /**
     * Handle the Employee "updated" event.
     */
    public function updated(Employee $employee): void
    {
        // Track history if important fields change
        $changes = [];
        $original = [];

        $trackedFields = ['position_id', 'department_id', 'branch_id', 'base_salary', 'employment_status'];

        foreach ($trackedFields as $field) {
            if ($employee->isDirty($field)) {
                $changes[$field] = $employee->{$field};
                $original[$field] = $employee->getOriginal($field);
            }
        }

        if (!empty($changes)) {
            EmployeeHistory::create([
                'employee_id' => $employee->id,
                'type' => 'mutation',
                'from_value' => $original,
                'to_value' => $changes,
                'effective_date' => now()->toDateString(),
                'notes' => 'Automatic mutation log via system update',
                'created_by' => Auth::id() ?? $employee->user_id,
            ]);
        }
    }
}
