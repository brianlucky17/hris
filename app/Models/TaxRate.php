<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TaxRate extends Model
{
    use HasUuid;

    protected $fillable = [
        'ptkp_category',
        'min_salary',
        'max_salary',
        'rate_percentage',
        'year',
    ];

    protected $casts = [
        'min_salary' => 'decimal:2',
        'max_salary' => 'decimal:2',
        'rate_percentage' => 'decimal:2',
    ];
}
