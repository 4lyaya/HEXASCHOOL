<?php

namespace App\Observers;

use App\Domains\Course\Models\Enrollment;
use App\Jobs\UpdateUserStatsJob;
use Illuminate\Support\Facades\Cache;

class EnrollmentObserver
{
    public function created(Enrollment $enrollment): void
    {
        // Update course enrollment count
        $enrollment->course->incrementEnrollmentCount();

        // Clear caches
        Cache::forget('enrollment.user.' . $enrollment->user_id . '.course.' . $enrollment->course_id);
        Cache::forget('enrollment.stats.course.' . $enrollment->course_id);

        // Update user stats
        UpdateUserStatsJob::dispatch($enrollment->user);

        activity()
            ->performedOn($enrollment)
            ->causedBy($enrollment->user)
            ->withProperties([
                'course_id' => $enrollment->course_id,
                'course_title' => $enrollment->course->title
            ])
            ->log('enrolled_course');
    }

    public function updated(Enrollment $enrollment): void
    {
        Cache::forget('enrollment.' . $enrollment->id);
        Cache::forget('enrollment.user.' . $enrollment->user_id . '.course.' . $enrollment->course_id);

        if ($enrollment->isDirty('status') && $enrollment->status === 'completed') {
            activity()
                ->performedOn($enrollment)
                ->causedBy($enrollment->user)
                ->log('completed_course');
        }
    }

    public function deleted(Enrollment $enrollment): void
    {
        $enrollment->course->decrementEnrollmentCount();

        Cache::forget('enrollment.' . $enrollment->id);
        Cache::forget('enrollment.user.' . $enrollment->user_id . '.course.' . $enrollment->course_id);
        Cache::forget('enrollment.stats.course.' . $enrollment->course_id);

        UpdateUserStatsJob::dispatch($enrollment->user);
    }
}
