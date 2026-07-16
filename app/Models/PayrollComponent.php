<?php

namespace App\Models;

use App\Enums\PayrollComponentType;
use App\Enums\PayrollComponentCategory;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class PayrollComponent extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'company_id', 'name', 'code', 'type', 'category',
        'is_taxable', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'type' => PayrollComponentType::class,
            'category' => PayrollComponentCategory::class,
            'is_taxable' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function payrollDetails()
    {
        return $this->hasMany(PayrollDetail::class);
    }

    public function salaryTemplateComponents()
    {
        return $this->hasMany(SalaryTemplateComponent::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEarnings($query)
    {
        return $query->where('type', PayrollComponentType::Earning);
    }

    public function scopeDeductions($query)
    {
        return $query->where('type', PayrollComponentType::Deduction);
    }
}
