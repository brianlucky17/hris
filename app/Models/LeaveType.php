<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasUuid, BelongsToCompany;

    protected $table = 'leave_types';

    protected $fillable = [
        'company_id', 'name', 'code', 'max_days_per_year',
        'is_carry_forward', 'max_carry_forward',
        'requires_attachment', 'is_paid', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'max_days_per_year' => 'integer',
            'is_carry_forward' => 'boolean',
            'max_carry_forward' => 'integer',
            'requires_attachment' => 'boolean',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
