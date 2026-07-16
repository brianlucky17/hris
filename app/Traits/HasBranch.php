<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasBranch
{
    /**
     * Boot the HasBranch trait.
     * Adds filtering by branch when user has branch restriction.
     */
    protected static function bootHasBranch(): void
    {
        static::addGlobalScope('branch', function (Builder $builder) {
            if (auth()->check() && auth()->user()->branch_id) {
                // Only scope if user is branch-restricted (not super admin or central HR)
                $user = auth()->user();
                if ($user->branch_id && !$user->hasAnyRole(['Super Administrator', 'HR Pusat', 'Owner Perusahaan', 'IT Administrator', 'Auditor'])) {
                    $builder->where($builder->getModel()->getTable() . '.branch_id', $user->branch_id);
                }
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->branch_id && empty($model->branch_id)) {
                $model->branch_id = auth()->user()->branch_id;
            }
        });
    }

    /**
     * Get the branch that owns the model.
     */
    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    /**
     * Scope a query to a specific branch.
     */
    public function scopeForBranch(Builder $query, string $branchId): Builder
    {
        return $query->withoutGlobalScope('branch')->where('branch_id', $branchId);
    }
}
