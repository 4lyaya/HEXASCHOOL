<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CleanupOldLogsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;

    public function __construct(
        protected int $days = 30
    ) {}

    public function handle(): void
    {
        $cutoff = now()->subDays($this->days);

        $deleted = ActivityLog::where('created_at', '<', $cutoff)->delete();

        Log::info('Old logs cleaned up', [
            'deleted_count' => $deleted,
            'older_than_days' => $this->days
        ]);
    }
}
