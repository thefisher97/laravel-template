<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Trait to automatically log changes in a model.
 */
trait HasAuditLog
{
    public static function bootHasAuditLog(): void
    {
        static::created(function ($model) {
            static::logAudit('CREATED', $model);
        });

        static::updated(function ($model) {
            static::logAudit('UPDATED', $model, $model->getOriginal());
        });

        static::deleted(function ($model) {
            static::logAudit('DELETED', $model);
        });
    }

    protected static function logAudit(string $action, $model, array $oldValues = []): void
    {
        $payload = [
            'model' => get_class($model),
            'id' => $model->getKey(),
            'action' => $action,
            'user_id' => Auth::id() ?? 'SYSTEM',
            'ip' => request()->ip() ?? 'CLI',
            'timestamp' => now()->toIso8601String(),
            'changes' => $action === 'UPDATED' ? $model->getChanges() : $model->getAttributes(),
        ];

        if (!empty($oldValues)) {
            $payload['previous'] = array_intersect_key($oldValues, $model->getChanges());
        }

        Log::channel('audit')->info("Model Audit: {$action}", $payload);
    }
}
