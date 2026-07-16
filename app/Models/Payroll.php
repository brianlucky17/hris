<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory, HasUuid, BelongsToCompany;

    protected $fillable = [
        'employee_id',
        'company_id',
        'month',
        'year',
        'period_start',
        'period_end',
        'period_name',
        'basic_salary',
        'allowances_amount',
        'deductions_amount',
        'net_salary',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function details()
    {
        return $this->hasMany(PayrollDetail::class);
    }
}