<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeEmergencyContact extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'name', 'relationship', 'phone', 'address',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
