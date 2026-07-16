<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use App\Traits\HasApprovalWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Reimbursement extends Model
{
    use HasFactory, HasUuid, SoftDeletes, BelongsToCompany, HasApprovalWorkflow;

    protected $fillable = [
        'employee_id', 'company_id', 'reimbursement_number',
        'date', 'total_amount', 'status', 'description',
        'approved_by', 'approved_at', 'paid_at', 'payroll_id',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'total_amount' => 'decimal:2',
            'status' => ApprovalStatus::class,
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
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

    public function items()
    {
        return $this->hasMany(ReimbursementItem::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function getApprovalWorkflow(): array
    {
        return config('hris.approval.reimbursement', [
            ['role' => 'supervisor', 'level' => 1],
            ['role' => 'manager', 'level' => 2],
            ['role' => 'finance', 'level' => 3],
        ]);
    }

    /**
     * Recalculate total from items.
     */
    public function recalculateTotal(): void
    {
        $this->update([
            'total_amount' => $this->items()->sum('amount'),
        ]);
    }

    public static function generateNumber(string $companyId): string
    {
        $count = static::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereYear('date', now()->year)
            ->count();
        return 'REIMB-' . now()->format('Ymd') . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    }
}