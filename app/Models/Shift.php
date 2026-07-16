<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'name',
        'start_time',
        'end_time',
        'is_overnight',
    ];
}
