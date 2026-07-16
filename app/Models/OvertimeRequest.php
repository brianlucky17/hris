<?php

namespace App\Models;

use App\Enums\OvertimeStatus;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use App\Traits\HasApprovalWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class OvertimeRequest extends Model
{
    use HasFactory, HasUuid, SoftDeletes, BelongsToCompany, HasApprovalWorkflow;

    protected $fillable = [
        'employee_id', 'company_id', 'date', 'start_time', 'end_time',
        'planned_hours', 'actual_hours', 'reason', 'status',
        'approved_by', 'approved_at', 'spl_number', 'payroll_rate',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'status' => OvertimeStatus::class,
            'planned_hours' => 'decimal:2',
            'actual_hours' => 'decimal:2',
            'payroll_rate' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getApprovalWorkflow(): array
    {
        return config('hris.approval.overtime', [
            ['role' => 'supervisor', 'level' => 1],
            ['role' => 'manager', 'level' => 2],
            ['role' => 'hr', 'level' => 3],
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', OvertimeStatus::Pending);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', OvertimeStatus::Approved);
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->whereMonth('date', $month)->whereYear('date', $year);
    }

    /**
     * Generate SPL number.
     */
    public static function generateSplNumber(string $companyId): string
    {
        $count = static::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereYear('created_at', now()->year)
            ->count() + 1;

        return sprintf('SPL/%s/%04d', now()->format('Y/m'), $count);
    }
}