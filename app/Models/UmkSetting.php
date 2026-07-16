<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class UmkSetting extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'company_id', 'branch_id', 'province', 'city', 'year', 'umk_amount',
    ];

    protected function casts(): array
    {
        return ['umk_amount' => 'decimal:2'];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
