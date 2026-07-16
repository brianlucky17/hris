<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class SalaryTemplate extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'company_id', 'name', 'position_id', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function components()
    {
        return $this->hasMany(SalaryTemplateComponent::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
