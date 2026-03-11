<?php

namespace App\Http\Controllers\Student;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\Quiz;
use App\Domains\Course\Models\QuizAttempt;
use App\Domains\Course\Services\ProgressService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    public function show(Course $course, Lesson $lesson, Quiz $quiz): View
    {
        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = auth()->user();
        $enrollment = $course->getUserEnrollment($user->id);

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course->slug)
                ->with('error', 'Anda harus mendaftar course ini terlebih dahulu.');
        }

        if (!$quiz->canAttempt($user->id)) {
            return redirect()->route('student.lessons.show', [$course, $lesson])
                ->with('error', 'Anda telah mencapai batas maksimal percobaan quiz ini.');
        }

        $bestAttempt = $quiz->getBestAttempt($user->id);
        $latestAttempt = $quiz->getLatestAttempt($user->id);
        $remainingAttempts = $quiz->max_attempts > 0
            ? $quiz->max_attempts - $quiz->attempts()->where('user_id', $user->id)->count()
            : '∞';

        return view('student.quizzes.show', compact('course', 'lesson', 'quiz', 'bestAttempt', 'latestAttempt', 'remainingAttempts'));
    }

    public function start(Course $course, Lesson $lesson, Quiz $quiz): View
    {
        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = auth()->user();
        $enrollment = $course->getUserEnrollment($user->id);

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course->slug)
                ->with('error', 'Anda harus mendaftar course ini terlebih dahulu.');
        }

        if (!$quiz->canAttempt($user->id)) {
            return redirect()->route('student.quizzes.show', [$course, $lesson, $quiz])
                ->with('error', 'Anda telah mencapai batas maksimal percobaan quiz ini.');
        }

        $attemptNumber = $quiz->attempts()->where('user_id', $user->id)->count() + 1;

        // Shuffle questions if enabled
        $questions = $quiz->questions;
        if ($quiz->shuffle_questions) {
            shuffle($questions);
        }

        // Shuffle options for each question if enabled
        if ($quiz->shuffle_answers) {
            foreach ($questions as &$question) {
                if (isset($question['options']) && is_array($question['options'])) {
                    shuffle($question['options']);
                }
            }
        }

        // Create attempt record
        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'enrollment_id' => $enrollment->id,
            'attempt_number' => $attemptNumber,
            'questions' => $questions,
            'answers' => [],
            'started_at' => now(),
        ]);

        return view('student.quizzes.attempt', compact('course', 'lesson', 'quiz', 'attempt', 'questions'));
    }

    public function submit(Request $request, Course $course, Lesson $lesson, Quiz $quiz, QuizAttempt $attempt): \Illuminate\Http\RedirectResponse
    {
        if ($attempt->user_id !== auth()->id() || $attempt->completed_at) {
            abort(403);
        }

        $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required',
            'time_taken' => 'nullable|integer',
        ]);

        $attempt->answers = $request->answers;
        $attempt->time_taken_seconds = $request->time_taken;
        $attempt->complete();

        // Update progress
        $enrollment = $attempt->enrollment;
        $this->progressService->updateQuizProgress(
            $enrollment,
            $lesson,
            $attempt->score,
            $attempt->passed
        );

        return redirect()->route('student.quizzes.result', [$course, $lesson, $quiz, $attempt])
            ->with('success', 'Quiz selesai!');
    }

    public function result(Course $course, Lesson $lesson, Quiz $quiz, QuizAttempt $attempt): View
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        $questions = $attempt->questions;
        $answers = $attempt->answers;
        $correctAnswers = $attempt->correct_answers;

        $results = [];
        foreach ($questions as $index => $question) {
            $userAnswer = $answers[$index] ?? null;
            $isCorrect = isset($correctAnswers[$index]) && $userAnswer == $correctAnswers[$index];

            $results[] = [
                'question' => $question,
                'user_answer' => $userAnswer,
                'correct_answer' => $correctAnswers[$index] ?? null,
                'is_correct' => $isCorrect,
                'explanation' => $question['explanation'] ?? null,
            ];
        }

        return view('student.quizzes.result', compact('course', 'lesson', 'quiz', 'attempt', 'results'));
    }
}
