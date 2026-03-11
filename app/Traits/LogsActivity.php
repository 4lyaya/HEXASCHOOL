<?php
// app/Traits/LogsActivity.php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function (Model $model) {
            static::logActivity('created', $model, null, $model->toArray());
        });

        static::updated(function (Model $model) {
            $oldValues = [];
            $newValues = [];

            foreach ($model->getChanges() as $key => $value) {
                if (!in_array($key, $model->getHidden())) {
                    $oldValues[$key] = $model->getOriginal($key);
                    $newValues[$key] = $value;
                }
            }

            if (!empty($newValues)) {
                static::logActivity('updated', $model, $oldValues, $newValues);
            }
        });

        static::deleted(function (Model $model) {
            static::logActivity('deleted', $model, $model->toArray(), null);
        });
    }

    protected static function logActivity(string $action, Model $model, ?array $oldValues, ?array $newValues)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ]);
    }
}
