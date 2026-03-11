<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Domains\Course\Services\ProgressService;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Http\Resources\LessonProgressResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    public function overview(Request $request): JsonResponse
    {
        $user = $request->user();
        $overall = $this->progressService->getUserOverallProgress($user);

        $recentActivities = $user->lessonProgress()
            ->with(['lesson', 'course'])
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'course_id' => $p->course_id,
                'course_title' => $p->course?->title,
                'lesson_id' => $p->lesson_id,
                'lesson_title' => $p->lesson?->title,
                'status' => $p->status,
                'progress' => $p->progress_percentage,
                'completed_at' => $p->completed_at?->diffForHumans(),
                'updated_at' => $p->updated_at->diffForHumans(),
            ]);

        $inProgressCourses = $user->enrollments()
            ->with(['course'])
            ->where('status', 'active')
            ->orderBy('last_accessed_at', 'desc')
            ->get()
            ->map(fn($e) => [
                'course' => [
                    'id' => $e->course->id,
                    'title' => $e->course->title,
                    'slug' => $e->course->slug,
                    'thumbnail' => $e->course->thumbnail_url,
                ],
                'progress' => $e->progress_percentage,
                'completed_lessons' => $e->completed_lessons,
                'total_lessons' => $e->total_lessons,
                'last_accessed' => $e->last_accessed_at?->diffForHumans(),
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'overall' => $overall,
                'in_progress_courses' => $inProgressCourses,
                'recent_activities' => $recentActivities,
            ]
        ]);
    }

    public function course(Request $request, int $courseId): JsonResponse
    {
        $user = $request->user();
        $enrollment = $user->enrollments()
            ->with(['course', 'course.lessons'])
            ->where('course_id', $courseId)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum terdaftar di course ini'
            ], 404);
        }

        $progress = $this->progressService->getCourseProgressSummary($enrollment);

        $lessons = $enrollment->course->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($lesson) use ($enrollment) {
                $lessonProgress = $enrollment->lessonProgress()
                    ->where('lesson_id', $lesson->id)
                    ->first();

                return [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'type' => $lesson->type,
                    'duration' => $lesson->duration_minutes,
                    'sort_order' => $lesson->sort_order,
                    'progress' => $lessonProgress ? [
                        'status' => $lessonProgress->status,
                        'progress_percentage' => $lessonProgress->progress_percentage,
                        'completed_at' => $lessonProgress->completed_at?->toISOString(),
                    ] : [
                        'status' => 'not_started',
                        'progress_percentage' => 0,
                    ],
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'enrollment' => new EnrollmentResource($enrollment),
                'summary' => $progress,
                'lessons' => $lessons,
            ]
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();

        $dailyProgress = $user->lessonProgress()
            ->where('updated_at', '>=', now()->subDays(7))
            ->get()
            ->groupBy(fn($p) => $p->updated_at->format('Y-m-d'))
            ->map(fn($items, $date) => [
                'date' => $date,
                'lessons_completed' => $items->where('status', 'completed')->count(),
                'minutes_spent' => $items->sum(function ($p) {
                    return $p->video_current_time ? ceil($p->video_current_time / 60) : 0;
                }),
            ])
            ->values();

        $courseProgress = $user->enrollments()
            ->with('course')
            ->get()
            ->map(fn($e) => [
                'course_id' => $e->course_id,
                'course_title' => $e->course->title,
                'progress' => $e->progress_percentage,
                'completed_at' => $e->completed_at?->toISOString(),
                'certificate_issued' => $e->certificate_issued,
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'daily_progress' => $dailyProgress,
                'course_progress' => $courseProgress,
                'total_lessons_completed' => $user->lessonProgress()->where('status', 'completed')->count(),
                'total_minutes_watched' => $user->lessonProgress()->sum('video_current_time'),
                'total_courses_completed' => $user->enrollments()->where('status', 'completed')->count(),
            ]
        ]);
    }
}
