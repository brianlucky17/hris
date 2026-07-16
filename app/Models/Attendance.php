<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use App\Traits\HasBranch;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasUuid, BelongsToCompany, HasBranch;

    protected $fillable = [
        'employee_id', 'company_id', 'branch_id', 'date',
        'clock_in', 'clock_out',
        'clock_in_latitude', 'clock_in_longitude',
        'clock_out_latitude', 'clock_out_longitude',
        'clock_in_selfie', 'clock_out_selfie',
        'clock_in_address', 'clock_out_address',
        'clock_in_device', 'clock_out_device',
        'office_location_id', 'status',
        'late_minutes', 'early_leave_minutes',
        'working_hours', 'overtime_hours',
        'is_fake_gps', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'clock_in' => 'datetime',
            'clock_out' => 'datetime',
            'clock_in_latitude' => 'decimal:8',
            'clock_in_longitude' => 'decimal:8',
            'clock_out_latitude' => 'decimal:8',
            'clock_out_longitude' => 'decimal:8',
            'clock_in_device' => 'array',
            'clock_out_device' => 'array',
            'status' => AttendanceStatus::class,
            'late_minutes' => 'integer',
            'early_leave_minutes' => 'integer',
            'working_hours' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'is_fake_gps' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function officeLocation()
    {
        return $this->belongsTo(OfficeLocation::class);
    }

    // ─── Scopes ──────────────────────────────────────────────

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }
}