<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

trait HasActivityLog
{
    public function activities(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'model');
    }

    public function logActivity(string $action, ?array $oldValues = null, ?array $newValues = null, ?string $description = null)
    {
        return ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ]);
    }

    public function getActivityLogs(int $limit = 50)
    {
        return $this->activities()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getActivityStats(): array
    {
        return [
            'total' => $this->activities()->count(),
            'last_7_days' => $this->activities()
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'by_action' => $this->activities()
                ->select('action', DB::raw('count(*) as total'))
                ->groupBy('action')
                ->get()
                ->pluck('total', 'action')
                ->toArray(),
        ];
    }
}
