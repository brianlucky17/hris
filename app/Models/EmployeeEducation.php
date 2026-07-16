<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeEducation extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'level', 'institution', 'major',
        'year_start', 'year_end', 'gpa', 'certificate',
    ];

    protected function casts(): array
    {
        return ['gpa' => 'decimal:2'];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
