<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasUuid, BelongsToCompany;

    protected $fillable = [
        'employee_id', 'company_id', 'reviewer_id', 'review_period',
        'overall_score', 'overall_grade', 'strengths',
        'improvements', 'comments', 'status',
    ];

    protected function casts(): array
    {
        return ['overall_score' => 'decimal:2'];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(Employee::class, 'reviewer_id');
    }

    public function details()
    {
        return $this->hasMany(PerformanceReviewDetail::class);
    }

    public function calculateOverallScore(): void
    {
        $score = $this->details->sum(fn ($d) => ($d->score ?? 0) * ($d->weight / 100));
        $this->update([
            'overall_score' => round($score, 2),
            'overall_grade' => match (true) {
                $score >= 90 => 'A',
                $score >= 80 => 'B',
                $score >= 70 => 'C',
                $score >= 60 => 'D',
                default => 'E',
            },
        ]);
    }
}
