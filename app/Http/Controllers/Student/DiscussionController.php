<?php

namespace App\Http\Controllers\Student;

use App\Domains\Course\Models\Course;
use App\Domains\Discussion\Models\Discussion;
use App\Domains\Discussion\Services\DiscussionService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscussionController extends Controller
{
    public function __construct(
        private DiscussionService $discussionService
    ) {}

    public function index(Request $request, Course $course): View
    {
        $filters = $request->only(['type', 'sort', 'tag']);
        $discussions = $this->discussionService->getCourseDiscussions($course->id, $filters);

        $stats = $this->discussionService->getCourseStats($course->id);

        return view('student.discussions.index', compact('course', 'discussions', 'stats'));
    }

    public function create(Course $course): View
    {
        $lessons = $course->lessons()->where('is_published', true)->get();

        return view('student.discussions.create', compact('course', 'lessons'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
            'type' => 'required|in:question,discussion,announcement',
            'lesson_id' => 'nullable|exists:lessons,id',
            'tags' => 'nullable|array',
        ]);

        $discussion = $this->discussionService->createDiscussion(
            array_merge($request->all(), ['course_id' => $course->id]),
            auth()->user()
        );

        return redirect()->route('student.discussions.show', [$course, $discussion])
            ->with('success', 'Diskusi berhasil dibuat.');
    }

    public function show(Course $course, Discussion $discussion): View
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $discussion = $this->discussionService->getDiscussion($discussion->id);
        $replies = $this->discussionService->getReplies($discussion);

        return view('student.discussions.show', compact('course', 'discussion', 'replies'));
    }

    public function reply(Request $request, Course $course, Discussion $discussion): RedirectResponse
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $request->validate([
            'content' => 'required|string|min:2',
        ]);

        $this->discussionService->addReply(
            $discussion,
            ['content' => $request->content],
            auth()->user()
        );

        return back()->with('success', 'Balasan berhasil ditambahkan.');
    }

    public function edit(Course $course, Discussion $discussion): View
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $this->authorize('update', $discussion);

        $lessons = $course->lessons()->where('is_published', true)->get();

        return view('student.discussions.edit', compact('course', 'discussion', 'lessons'));
    }

    public function update(Request $request, Course $course, Discussion $discussion): RedirectResponse
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $this->authorize('update', $discussion);

        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
            'lesson_id' => 'nullable|exists:lessons,id',
            'tags' => 'nullable|array',
        ]);

        $this->discussionService->updateDiscussion($discussion, $request->all(), auth()->user());

        return redirect()->route('student.discussions.show', [$course, $discussion])
            ->with('success', 'Diskusi berhasil diperbarui.');
    }

    public function destroy(Course $course, Discussion $discussion): RedirectResponse
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $this->authorize('delete', $discussion);

        $this->discussionService->deleteDiscussion($discussion, auth()->user());

        return redirect()->route('student.discussions.index', $course)
            ->with('success', 'Diskusi berhasil dihapus.');
    }

    public function vote(Request $request, Course $course, Discussion $discussion): RedirectResponse
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $voted = $this->discussionService->toggleVote($discussion, auth()->user());

        return back()->with('success', $voted ? 'Vote ditambahkan' : 'Vote dihapus');
    }

    public function markSolution(Request $request, Course $course, Discussion $discussion, $replyId): RedirectResponse
    {
        if ($discussion->course_id !== $course->id) {
            abort(404);
        }

        $reply = $discussion->replies()->findOrFail($replyId);

        $this->discussionService->markAsSolution($reply, auth()->user());

        return back()->with('success', 'Jawaban ditandai sebagai solusi.');
    }
}
