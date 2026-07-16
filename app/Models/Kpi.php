<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Kpi extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'employee_id', 'company_id', 'period_month', 'period_year',
        'total_score', 'grade', 'status', 'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'period_month' => 'integer',
            'total_score' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function indicators()
    {
        return $this->hasMany(KpiIndicator::class);
    }

    /**
     * Calculate total score from indicators.
     */
    public function calculateScore(): void
    {
        $totalScore = $this->indicators->sum(function ($indicator) {
            return ($indicator->score ?? 0) * ($indicator->weight / 100);
        });

        $this->update([
            'total_score' => round($totalScore, 2),
            'grade' => $this->determineGrade($totalScore),
        ]);
    }

    protected function determineGrade(float $score): string
    {
        return match (true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            $score >= 60 => 'D',
            default => 'E',
        };
    }

    public function scopeForPeriod($query, int $month, int $year)
    {
        return $query->where('period_month', $month)->where('period_year', $year);
    }
}
