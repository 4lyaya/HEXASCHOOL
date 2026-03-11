<?php

namespace App\Console\Commands;

use App\Domains\Course\Models\Enrollment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckExpiredEnrollments extends Command
{
    protected $signature = 'enrollments:check-expired';
    protected $description = 'Check and update expired enrollments';

    public function handle()
    {
        $expired = Enrollment::where('expires_at', '<', now())
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        $this->info("{$expired} enrollments marked as expired.");
        Log::info('Expired enrollments checked', ['count' => $expired]);
    }
}
