<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class SalaryTemplateComponent extends Model
{
    use HasUuid;

    protected $fillable = [
        'salary_template_id', 'payroll_component_id', 'amount', 'formula',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function salaryTemplate()
    {
        return $this->belongsTo(SalaryTemplate::class);
    }

    public function payrollComponent()
    {
        return $this->belongsTo(PayrollComponent::class);
    }
}
