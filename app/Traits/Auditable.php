<?php

namespace App\Traits;

use App\Models\AuditLog;

trait Auditable
{
    /**
     * Boot the Auditable trait.
     */
    protected static function bootAuditable(): void
    {
        static::created(function ($model) {
            $model->logAudit('created', null, $model->toArray());
        });

        static::updated(function ($model) {
            $original = $model->getOriginal();
            $changes = $model->getChanges();

            // Remove timestamp fields from audit
            unset($changes['updated_at']);

            if (!empty($changes)) {
                $oldValues = array_intersect_key($original, $changes);
                $model->logAudit('updated', $oldValues, $changes);
            }
        });

        static::deleted(function ($model) {
            $model->logAudit('deleted', $model->toArray(), null);
        });
    }

    /**
     * Get audit logs for this model.
     */
    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }

    /**
     * Log an audit event.
     */
    protected function logAudit(string $event, ?array $oldValues, ?array $newValues): void
    {
        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'company_id' => $this->company_id ?? auth()->user()?->company_id,
                'auditable_type' => get_class($this),
                'auditable_id' => $this->getKey(),
                'event' => $event,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip() ?? '127.0.0.1',
                'user_agent' => request()->userAgent(),
                'url' => request()->fullUrl(),
            ]);
        } catch (\Exception $e) {
            // Silently fail - audit should not break operations
            logger()->warning('Audit log failed: ' . $e->getMessage());
        }
    }
}
