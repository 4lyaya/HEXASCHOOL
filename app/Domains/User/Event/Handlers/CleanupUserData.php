<?php

namespace App\Domains\User\Events\Handlers;

use App\Domains\User\Events\UserDeleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CleanupUserData implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserDeleted $event): void
    {
        try {
            // Delete avatar if exists
            if ($event->user->avatar) {
                Storage::disk('public')->delete($event->user->avatar);
            }

            // Anonymize user data for GDPR compliance
            $event->user->update([
                'name' => 'Deleted User',
                'email' => 'deleted_' . $event->user->id . '@example.com',
                'username' => null,
                'avatar' => null,
                'bio' => null,
                'phone' => null,
                'school_name' => null,
                'deleted_at' => now(),
            ]);

            Log::info('User data cleaned up after deletion', [
                'user_id' => $event->user->id,
                'deleted_by' => $event->deletedBy
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to cleanup user data', [
                'user_id' => $event->user->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}