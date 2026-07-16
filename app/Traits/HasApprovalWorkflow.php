<?php

namespace App\Traits;

use App\Models\Approval;
use App\Enums\ApprovalStatus;

trait HasApprovalWorkflow
{
    /**
     * Boot the HasApprovalWorkflow trait.
     */
    protected static function bootHasApprovalWorkflow(): void
    {
        static::created(function ($model) {
            if (method_exists($model, 'getApprovalWorkflow')) {
                $model->createApprovalWorkflow();
            }
        });
    }

    /**
     * Get all approval records for this model.
     */
    public function approvals()
    {
        return $this->morphMany(Approval::class, 'approvable')->orderBy('level');
    }

    /**
     * Get the current pending approval.
     */
    public function currentApproval()
    {
        return $this->approvals()->where('status', ApprovalStatus::Pending)->orderBy('level')->first();
    }

    /**
     * Create the approval workflow chain.
     */
    public function createApprovalWorkflow(): void
    {
        $workflow = $this->getApprovalWorkflow();

        foreach ($workflow as $step) {
            $this->approvals()->create([
                'company_id' => $this->company_id,
                'level' => $step['level'],
                'role' => $step['role'],
                'approver_id' => $this->resolveApprover($step['role']),
                'status' => ApprovalStatus::Pending,
            ]);
        }
    }

    /**
     * Process approval for a specific level.
     */
    public function processApproval(string $approverId, ApprovalStatus $status, ?string $notes = null): bool
    {
        $currentApproval = $this->currentApproval();

        if (!$currentApproval) {
            return false;
        }

        $currentApproval->update([
            'approver_id' => $approverId,
            'status' => $status,
            'notes' => $notes,
            'approved_at' => now(),
        ]);

        if ($status === ApprovalStatus::Rejected) {
            $this->update(['status' => ApprovalStatus::Rejected]);
            return true;
        }

        if (!$this->currentApproval()) {
            $this->update(['status' => ApprovalStatus::Approved]);
            if (method_exists($this, 'onApprovalApproved')) {
                $this->onApprovalApproved();
            }
        }

        return true;
    }

    /**
     * Resolve the approver ID based on their role.
     */
    protected function resolveApprover(string $role): ?string
    {
        return null;
    }
}