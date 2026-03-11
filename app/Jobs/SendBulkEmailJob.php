<?php

namespace App\Jobs;

use App\Domains\User\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBulkEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;

    public function __construct(
        protected array $userIds,
        protected $mailable,
        protected array $filters = []
    ) {}

    public function handle(): void
    {
        $query = User::whereIn('id', $this->userIds);

        // Apply filters
        if (!empty($this->filters)) {
            if (isset($this->filters['role'])) {
                $query->whereHas('roles', fn($q) => $q->where('slug', $this->filters['role']));
            }
            if (isset($this->filters['track'])) {
                $query->where('track_id', $this->filters['track']);
            }
        }

        $users = $query->get();
        $successCount = 0;
        $failedCount = 0;

        foreach ($users as $user) {
            try {
                Mail::to($user->email)->send($this->mailable);
                $successCount++;
            } catch (\Exception $e) {
                $failedCount++;
                Log::error('Bulk email failed', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }

            // Rate limiting
            if ($successCount % 50 == 0) {
                sleep(1);
            }
        }

        Log::info('Bulk email completed', [
            'total' => $users->count(),
            'success' => $successCount,
            'failed' => $failedCount
        ]);
    }
}
