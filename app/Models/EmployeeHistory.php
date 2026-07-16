<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeHistory extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'type', 'from_value', 'to_value',
        'effective_date', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'from_value' => 'array',
            'to_value' => 'array',
            'effective_date' => 'date',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
