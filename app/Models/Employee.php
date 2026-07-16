<?php

namespace App\Models;

use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use App\Traits\HasBranch;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory, HasUuid, SoftDeletes, BelongsToCompany, HasBranch, Auditable;

    protected $fillable = [
        'user_id',
        'company_id',
        'branch_id',
        'department_id',
        'position_id',
        'supervisor_id',
        'employee_id_number',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'place_of_birth',
        'religion',
        'marital_status',
        'blood_type',
        'nik_ktp',
        'npwp',
        'bpjs_kesehatan',
        'bpjs_ketenagakerjaan',
        'phone',
        'address',
        'city',
        'province',
        'postal_code',
        'employment_status',
        'join_date',
        'end_date',
        'resign_date',
        'base_salary',
        'ptkp_status',
        'tax_method',
        'photo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'employment_status' => EmploymentStatus::class,
            'date_of_birth' => 'date',
            'join_date' => 'date',
            'end_date' => 'date',
            'resign_date' => 'date',
            'base_salary' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // ─── Accessors ───────────────────────────────────────────

    public function getNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    // ─── Relationships ───────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'supervisor_id');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function reimbursements()
    {
        return $this->hasMany(Reimbursement::class);
    }
}