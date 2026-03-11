<?php

namespace App\Traits;

use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Models\LessonProgress;

trait HasCourseProgress
{
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function getTotalCompletedLessonsAttribute()
    {
        return $this->lessonProgress()
            ->where('status', 'completed')
            ->count();
    }

    public function getOverallProgressAttribute()
    {
        $totalLessons = $this->enrollments()->sum('total_lessons');
        $completedLessons = $this->total_completed_lessons;

        if ($totalLessons === 0) return 0;

        return round(($completedLessons / $totalLessons) * 100);
    }

    public function getCompletedCoursesAttribute()
    {
        return $this->enrollments()
            ->where('status', 'completed')
            ->count();
    }

    public function getInProgressCoursesAttribute()
    {
        return $this->enrollments()
            ->where('status', 'active')
            ->count();
    }
}
