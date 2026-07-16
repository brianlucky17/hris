<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'leave_type_id', 'year',
        'total_days', 'used_days', 'remaining_days', 'carry_forward_days',
    ];

    protected function casts(): array
    {
        return [
            'total_days' => 'integer',
            'used_days' => 'integer',
            'remaining_days' => 'integer',
            'carry_forward_days' => 'integer',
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

    /**
     * Recalculate remaining days.
     */
    public function recalculate(): void
    {
        $this->remaining_days = ($this->total_days + $this->carry_forward_days) - $this->used_days;
        $this->save();
    }

    /**
     * Check if balance is sufficient.
     */
    public function hasSufficientBalance(int $days): bool
    {
        return $this->remaining_days >= $days;
    }
}
