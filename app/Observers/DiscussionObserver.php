<?php

namespace App\Observers;

use App\Domains\Discussion\Models\Discussion;
use Illuminate\Support\Facades\Cache;

class DiscussionObserver
{
    public function created(Discussion $discussion): void
    {
        Cache::forget('discussions.course.' . $discussion->course_id);
        Cache::forget('discussions.user.' . $discussion->user_id);

        activity()
            ->performedOn($discussion)
            ->causedBy($discussion->user)
            ->withProperties([
                'course_id' => $discussion->course_id,
                'title' => $discussion->title
            ])
            ->log('created_discussion');
    }

    public function updated(Discussion $discussion): void
    {
        Cache::forget('discussion.' . $discussion->id);
        Cache::forget('discussions.course.' . $discussion->course_id);
    }

    public function deleted(Discussion $discussion): void
    {
        Cache::forget('discussion.' . $discussion->id);
        Cache::forget('discussions.course.' . $discussion->course_id);
    }
}
