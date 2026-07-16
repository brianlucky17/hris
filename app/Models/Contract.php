<?php

namespace App\Models;

use App\Enums\ContractType;
use App\Enums\ContractStatus;
use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory, HasUuid, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'employee_id', 'company_id', 'contract_number', 'contract_type',
        'start_date', 'end_date', 'salary', 'file_path', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return [
            'contract_type' => ContractType::class,
            'status' => ContractStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', ContractStatus::Active);
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', ContractStatus::Active)
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now(), now()->addDays($days)]);
    }
}
