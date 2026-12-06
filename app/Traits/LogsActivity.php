<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

trait LogsActivity
{
    protected static array $excludedAuditAttributes = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            ActivityLog::record(
                'created',
                $model,
                static::resolveActivityDescription($model, 'created'),
                null,
                static::filterAuditAttributes($model->getAttributes())
            );
        });

        static::updated(function (Model $model) {
            $dirty = static::filterAuditAttributes($model->getDirty());
            if (empty($dirty)) {
                return;
            }

            $oldValues = [];
            foreach (array_keys($dirty) as $key) {
                $oldValues[$key] = $model->getOriginal($key);
            }

            ActivityLog::record(
                'updated',
                $model,
                static::resolveActivityDescription($model, 'updated'),
                static::filterAuditAttributes($oldValues),
                $dirty
            );
        });

        static::deleted(function (Model $model) {
            ActivityLog::record(
                'deleted',
                $model,
                static::resolveActivityDescription($model, 'deleted'),
                static::filterAuditAttributes($model->getOriginal()),
                null
            );
        });

        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            static::restored(function (Model $model) {
                ActivityLog::record(
                    'restored',
                    $model,
                    static::resolveActivityDescription($model, 'restored'),
                    null,
                    static::filterAuditAttributes($model->getAttributes())
                );
            });
        }
    }

    protected static function filterAuditAttributes(array $attributes): array
    {
        return array_diff_key($attributes, array_flip(static::$excludedAuditAttributes));
    }

    protected static function resolveActivityDescription(Model $model, string $action): string
    {
        if (method_exists($model, 'activityDescription')) {
            return $model->activityDescription($action);
        }

        $verb = match ($action) {
            'created' => 'Menambahkan',
            'updated' => 'Memperbarui',
            'deleted' => 'Menghapus',
            'restored' => 'Memulihkan',
            default => ucfirst($action),
        };

        return "{$verb} data " . class_basename($model) . " #{$model->getKey()}";
    }
}

