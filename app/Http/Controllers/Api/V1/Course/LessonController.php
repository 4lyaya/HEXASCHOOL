<?php

namespace App\Http\Controllers\Api\V1\Course;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Services\ProgressService;
use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    public function show(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        // Verify lesson belongs to course
        if ($lesson->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Lesson tidak valid untuk course ini'
            ], 400);
        }

        $user = $request->user();
        $enrollment = $course->getUserEnrollment($user->id);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus terdaftar untuk mengakses lesson ini'
            ], 403);
        }

        // Mark lesson as started
        $this->progressService->markLessonStarted($enrollment, $lesson);

        return response()->json([
            'success' => true,
            'data' => new LessonResource($lesson)
        ]);
    }

    public function complete(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        // Verify lesson belongs to course
        if ($lesson->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Lesson tidak valid untuk course ini'
            ], 400);
        }

        $user = $request->user();
        $enrollment = $course->getUserEnrollment($user->id);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus terdaftar untuk mengakses lesson ini'
            ], 403);
        }

        $this->progressService->markLessonCompleted($enrollment, $lesson);

        return response()->json([
            'success' => true,
            'message' => 'Lesson berhasil diselesaikan',
            'data' => [
                'completed' => true,
                'progress' => $enrollment->progress_percentage,
                'next_lesson' => $this->getNextLesson($enrollment),
            ]
        ]);
    }

    public function updateProgress(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        $request->validate([
            'current_time' => 'required|integer|min:0',
            'duration' => 'required|integer|min:0',
        ]);

        // Verify lesson belongs to course
        if ($lesson->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Lesson tidak valid untuk course ini'
            ], 400);
        }

        $user = $request->user();
        $enrollment = $course->getUserEnrollment($user->id);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus terdaftar untuk mengakses lesson ini'
            ], 403);
        }

        $progress = $this->progressService->updateVideoProgress(
            $enrollment,
            $lesson,
            $request->current_time,
            $request->duration
        );

        return response()->json([
            'success' => true,
            'data' => [
                'progress_percentage' => $progress->progress_percentage,
                'status' => $progress->status,
                'completed' => $progress->status === 'completed',
            ]
        ]);
    }

    private function getNextLesson($enrollment)
    {
        $completedIds = $enrollment->completed_lesson_ids ?? [];

        $nextLesson = Lesson::where('course_id', $enrollment->course_id)
            ->where('is_published', true)
            ->whereNotIn('id', $completedIds)
            ->orderBy('sort_order')
            ->first();

        if (!$nextLesson) {
            return null;
        }

        return [
            'id' => $nextLesson->id,
            'title' => $nextLesson->title,
            'slug' => $nextLesson->slug,
        ];
    }
}
