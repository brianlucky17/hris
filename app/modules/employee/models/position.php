<?php

namespace App\Modules\Employee\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Position extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['company_id', 'name', 'base_salary', 'allowance_templates'];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'allowance_templates' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
