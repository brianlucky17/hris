<?php

namespace App\Modules\Attendance\Models;

use App\Modules\Employee\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Attendance extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'employee_id', 'date', 'clock_in', 'clock_out',
        'clock_in_latitude', 'clock_in_longitude', 'clock_in_selfie', 'status', 'face_verified'
    ];

    protected $casts = [
        'date' => 'date',
        'face_verified' => 'boolean',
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

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
