<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\Quiz;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManageQuizController extends Controller
{
    public function index(Course $course, Lesson $lesson): View
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $quiz = $lesson->quiz;

        return view('instructor.quizzes.index', compact('course', 'lesson', 'quiz'));
    }

    public function create(Course $course, Lesson $lesson): View
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        return view('instructor.quizzes.create', compact('course', 'lesson'));
    }

    public function store(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:0',
            'passing_score' => 'required|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:0',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.type' => 'required|in:multiple_choice,true_false,short_answer',
            'questions.*.options' => 'required_if:questions.*.type,multiple_choice|nullable|array',
            'questions.*.correct_answer' => 'required',
            'questions.*.points' => 'required|integer|min:1|max:10',
            'questions.*.explanation' => 'nullable|string',
            'shuffle_questions' => 'boolean',
            'shuffle_answers' => 'boolean',
            'show_correct_answers' => 'boolean',
            'show_explanation' => 'boolean',
        ]);

        $quiz = $lesson->quiz()->create([
            'course_id' => $course->id,
            'title' => $request->title,
            'description' => $request->description,
            'instructions' => $request->instructions,
            'time_limit_minutes' => $request->time_limit_minutes,
            'passing_score' => $request->passing_score,
            'max_attempts' => $request->max_attempts,
            'questions' => $request->questions,
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_answers' => $request->boolean('shuffle_answers'),
            'show_correct_answers' => $request->boolean('show_correct_answers'),
            'show_explanation' => $request->boolean('show_explanation'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('instructor.quizzes.index', [$course, $lesson])
            ->with('success', 'Quiz berhasil dibuat.');
    }

    public function edit(Course $course, Lesson $lesson, Quiz $quiz): View
    {
        $this->authorize('update', $course);

        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            abort(404);
        }

        return view('instructor.quizzes.edit', compact('course', 'lesson', 'quiz'));
    }

    public function update(Request $request, Course $course, Lesson $lesson, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:0',
            'passing_score' => 'required|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:0',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.type' => 'required|in:multiple_choice,true_false,short_answer',
            'questions.*.options' => 'required_if:questions.*.type,multiple_choice|nullable|array',
            'questions.*.correct_answer' => 'required',
            'questions.*.points' => 'required|integer|min:1|max:10',
            'questions.*.explanation' => 'nullable|string',
            'shuffle_questions' => 'boolean',
            'shuffle_answers' => 'boolean',
            'show_correct_answers' => 'boolean',
            'show_explanation' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $quiz->update($request->all());

        return redirect()->route('instructor.quizzes.index', [$course, $lesson])
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Course $course, Lesson $lesson, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            abort(404);
        }

        $quiz->delete();

        return redirect()->route('instructor.quizzes.index', [$course, $lesson])
            ->with('success', 'Quiz berhasil dihapus.');
    }

    public function results(Course $course, Lesson $lesson, Quiz $quiz): View
    {
        $this->authorize('update', $course);

        if ($quiz->lesson_id !== $lesson->id || $lesson->course_id !== $course->id) {
            abort(404);
        }

        $attempts = $quiz->attempts()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_attempts' => $quiz->attempts()->count(),
            'passed_attempts' => $quiz->attempts()->where('passed', true)->count(),
            'average_score' => $quiz->attempts()->avg('score'),
            'unique_students' => $quiz->attempts()->distinct('user_id')->count('user_id'),
        ];

        return view('instructor.quizzes.results', compact('course', 'lesson', 'quiz', 'attempts', 'stats'));
    }
}
