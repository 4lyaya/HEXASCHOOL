<?php

namespace App\Observers;

use App\Domains\Course\Models\Course;
use Illuminate\Support\Facades\Cache;

class CourseObserver
{
    public function created(Course $course): void
    {
        Cache::forget('courses.featured');
        Cache::forget('courses.published');

        activity()
            ->performedOn($course)
            ->causedBy(auth()->user())
            ->log('created_course');
    }

    public function updated(Course $course): void
    {
        Cache::forget('course.' . $course->id);
        Cache::forget('courses.featured');
        Cache::forget('courses.published');

        if ($course->isDirty('is_published')) {
            activity()
                ->performedOn($course)
                ->causedBy(auth()->user())
                ->withProperties(['is_published' => $course->is_published])
                ->log($course->is_published ? 'published_course' : 'unpublished_course');
        }
    }

    public function deleted(Course $course): void
    {
        Cache::forget('course.' . $course->id);
        Cache::forget('courses.featured');
        Cache::forget('courses.published');
    }

    public function restored(Course $course): void
    {
        Cache::forget('course.' . $course->id);
    }

    public function forceDeleted(Course $course): void
    {
        Cache::forget('course.' . $course->id);
    }
}
