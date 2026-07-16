<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class KpiIndicator extends Model
{
    use HasUuid;

    protected $fillable = [
        'kpi_id', 'name', 'target', 'actual', 'weight', 'score', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'target' => 'decimal:2',
            'actual' => 'decimal:2',
            'weight' => 'decimal:2',
            'score' => 'decimal:2',
        ];
    }

    public function kpi()
    {
        return $this->belongsTo(Kpi::class);
    }

    /**
     * Calculate score based on actual vs target.
     */
    public function calculateScore(): void
    {
        if ($this->target > 0 && $this->actual !== null) {
            $achievement = ($this->actual / $this->target) * 100;
            $this->update(['score' => min(round($achievement, 2), 100)]);
        }
    }
}
