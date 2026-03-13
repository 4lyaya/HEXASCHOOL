<?php

namespace App\Http\Controllers\Api\V1;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\Quiz;
use App\Domains\Course\Models\QuizAttempt;
use App\Domains\Course\Services\QuizService;
use App\Domains\Course\Services\EnrollmentService;
use App\Http\Controllers\Controller;
use App\Http\Resources\QuizResource;
use App\Http\Resources\QuizAttemptResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct(
        private QuizService $quizService,
        private EnrollmentService $enrollmentService
    ) {}

    public function show(Course $course, Lesson $lesson, Quiz $quiz): JsonResponse
    {
        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz not found for this lesson'
            ], 404);
        }

        $user = auth()->user();
        $enrollment = $this->enrollmentService->getUserEnrollment($user, $course);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'You must be enrolled to take this quiz'
            ], 403);
        }

        $canAttempt = $quiz->canAttempt($user->id);
        $bestAttempt = $quiz->getBestAttempt($user->id);
        $latestAttempt = $quiz->getLatestAttempt($user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => new QuizResource($quiz),
                'can_attempt' => $canAttempt,
                'best_attempt' => $bestAttempt ? new QuizAttemptResource($bestAttempt) : null,
                'latest_attempt' => $latestAttempt ? new QuizAttemptResource($latestAttempt) : null,
                'remaining_attempts' => $quiz->max_attempts > 0
                    ? $quiz->max_attempts - $quiz->attempts()->where('user_id', $user->id)->count()
                    : -1,
            ]
        ]);
    }

    public function start(Course $course, Lesson $lesson, Quiz $quiz): JsonResponse
    {
        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz not found for this lesson'
            ], 404);
        }

        $user = auth()->user();
        $enrollment = $this->enrollmentService->getUserEnrollment($user, $course);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'You must be enrolled to take this quiz'
            ], 403);
        }

        try {
            $attempt = $this->quizService->startAttempt($user, $quiz, $enrollment);

            return response()->json([
                'success' => true,
                'data' => [
                    'attempt' => new QuizAttemptResource($attempt),
                    'questions' => $attempt->questions,
                    'time_limit' => $quiz->time_limit_minutes,
                    'started_at' => $attempt->started_at,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function submit(Request $request, Course $course, Lesson $lesson, Quiz $quiz, QuizAttempt $attempt): JsonResponse
    {
        if ($attempt->user_id !== auth()->id() || $attempt->completed_at) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid attempt'
            ], 403);
        }

        $request->validate([
            'answers' => 'required|array',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        try {
            $completedAttempt = $this->quizService->submitAttempt(
                $attempt,
                $request->answers,
                $request->time_taken
            );

            return response()->json([
                'success' => true,
                'message' => 'Quiz submitted successfully',
                'data' => [
                    'attempt' => new QuizAttemptResource($completedAttempt),
                    'score' => $completedAttempt->score,
                    'passed' => $completedAttempt->passed,
                    'correct_count' => $completedAttempt->correct_count,
                    'total_questions' => $completedAttempt->total_questions,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function results(Course $course, Lesson $lesson, Quiz $quiz, QuizAttempt $attempt): JsonResponse
    {
        if ($attempt->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'attempt' => new QuizAttemptResource($attempt),
                'questions' => $attempt->questions,
                'answers' => $attempt->answers,
                'correct_answers' => $quiz->show_correct_answers ? $attempt->correct_answers : null,
                'explanations' => $quiz->show_explanation ? $this->getExplanations($quiz) : null,
            ]
        ]);
    }

    private function getExplanations(Quiz $quiz): array
    {
        $explanations = [];
        foreach ($quiz->questions as $index => $question) {
            $explanations[$index] = $question['explanation'] ?? null;
        }
        return $explanations;
    }
}
