<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TaxProfileDetail extends Model
{
    use HasUuid;

    protected $fillable = [
        'tax_profile_id',
        'category',
        'min_salary',
        'max_salary',
        'rate_percentage',
        'fixed_amount',
    ];

    protected function casts(): array
    {
        return [
            'min_salary' => 'decimal:2',
            'max_salary' => 'decimal:2',
            'rate_percentage' => 'decimal:2',
            'fixed_amount' => 'decimal:2',
        ];
    }

    public function taxProfile()
    {
        return $this->belongsTo(TaxProfile::class);
    }
}
