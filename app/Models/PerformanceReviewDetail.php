<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class PerformanceReviewDetail extends Model
{
    use HasUuid;

    protected $fillable = [
        'performance_review_id', 'criteria', 'weight', 'score', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'score' => 'decimal:2',
        ];
    }

    public function performanceReview()
    {
        return $this->belongsTo(PerformanceReview::class);
    }
}
