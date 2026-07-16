<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'company_id', 'branch_id', 'work_start_time', 'work_end_time',
        'late_tolerance_minutes', 'early_checkout_tolerance',
        'require_selfie', 'require_gps', 'allow_fake_gps', 'working_days',
    ];

    protected function casts(): array
    {
        return [
            'late_tolerance_minutes' => 'integer',
            'early_checkout_tolerance' => 'integer',
            'require_selfie' => 'boolean',
            'require_gps' => 'boolean',
            'allow_fake_gps' => 'boolean',
            'working_days' => 'array',
        ];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
