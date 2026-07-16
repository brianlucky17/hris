<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use App\Traits\HasApprovalWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory, HasUuid, SoftDeletes, BelongsToCompany, HasApprovalWorkflow;

    protected $fillable = [
        'employee_id', 'company_id', 'leave_type_id',
        'start_date', 'end_date', 'total_days', 'reason',
        'attachment', 'status', 'approved_by', 'approved_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_days' => 'integer',
            'status' => ApprovalStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getApprovalWorkflow(): array
    {
        return config('hris.approval.leave', [
            ['role' => 'supervisor', 'level' => 1],
            ['role' => 'manager', 'level' => 2],
            ['role' => 'hr', 'level' => 3],
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', ApprovalStatus::Pending);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', ApprovalStatus::Approved);
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->where(function ($q) use ($month, $year) {
            $q->whereMonth('start_date', $month)->whereYear('start_date', $year);
        })->orWhere(function ($q) use ($month, $year) {
            $q->whereMonth('end_date', $month)->whereYear('end_date', $year);
        });
    }
}