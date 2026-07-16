<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TaxProfile extends Model
{
    use HasUuid;

    protected $fillable = [
        'name',
        'type', // 'official' or 'custom'
        'year',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function details()
    {
        return $this->hasMany(TaxProfileDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfficial($query)
    {
        return $query->where('type', 'official');
    }

    public function scopeCustom($query)
    {
        return $query->where('type', 'custom');
    }
}
