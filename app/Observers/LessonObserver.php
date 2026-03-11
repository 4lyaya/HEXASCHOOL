<?php

namespace App\Observers;

use App\Domains\Course\Models\Lesson;
use Illuminate\Support\Facades\Cache;

class LessonObserver
{
    public function created(Lesson $lesson): void
    {
        // Update course total lessons count
        $course = $lesson->course;
        $course->increment('total_lessons');

        // Update section counts if assigned
        if ($lesson->section_id) {
            $lesson->section->updateLessonCounts();
        }

        Cache::forget('course.' . $lesson->course_id);
        Cache::forget('lessons.course.' . $lesson->course_id);
    }

    public function updated(Lesson $lesson): void
    {
        Cache::forget('lesson.' . $lesson->id);
        Cache::forget('course.' . $lesson->course_id);
        Cache::forget('lessons.course.' . $lesson->course_id);

        // Update section counts if section changed
        if ($lesson->isDirty('section_id')) {
            if ($lesson->getOriginal('section_id')) {
                $oldSection = $lesson->course->sections()
                    ->find($lesson->getOriginal('section_id'));
                if ($oldSection) {
                    $oldSection->updateLessonCounts();
                }
            }
            if ($lesson->section_id) {
                $lesson->section->updateLessonCounts();
            }
        }
    }

    public function deleted(Lesson $lesson): void
    {
        $lesson->course->decrement('total_lessons');

        if ($lesson->section_id) {
            $lesson->section->updateLessonCounts();
        }

        Cache::forget('lesson.' . $lesson->id);
        Cache::forget('course.' . $lesson->course_id);
        Cache::forget('lessons.course.' . $lesson->course_id);
    }
}
