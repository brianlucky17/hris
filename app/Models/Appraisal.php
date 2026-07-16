<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Appraisal extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'employee_id',
        'company_id',
        'appraiser_id',
        'period',
        'score',
        'comments',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function appraiser()
    {
        return $this->belongsTo(Employee::class, 'appraiser_id');
    }
}
