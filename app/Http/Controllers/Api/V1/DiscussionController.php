<?php

namespace App\Http\Controllers\Api\V1;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Services\DiscussionService;
use App\Http\Controllers\Controller;
use App\Http\Resources\DiscussionResource;
use App\Http\Resources\DiscussionReplyResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    public function __construct(
        private DiscussionService $discussionService
    ) {}

    public function index(Request $request, Course $course): JsonResponse
    {
        $filters = $request->only(['type', 'lesson_id', 'user_id', 'sort', 'tag', 'unanswered']);
        $discussions = $this->discussionService->getCourseDiscussions($course->id, $filters);

        return response()->json([
            'success' => true,
            'data' => DiscussionResource::collection($discussions),
            'meta' => [
                'current_page' => $discussions->currentPage(),
                'last_page' => $discussions->lastPage(),
                'per_page' => $discussions->perPage(),
                'total' => $discussions->total(),
            ]
        ]);
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
            'type' => 'required|in:question,discussion,announcement',
            'lesson_id' => 'nullable|exists:lessons,id',
            'tags' => 'nullable|array',
        ]);

        try {
            $discussion = $this->discussionService->createDiscussion(
                array_merge($request->all(), ['course_id' => $course->id]),
                auth()->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Discussion created successfully',
                'data' => new DiscussionResource($discussion)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        $replies = $discussion->replies()
            ->with('user')
            ->orderBy('created_at')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'discussion' => new DiscussionResource($discussion),
                'replies' => DiscussionReplyResource::collection($replies),
                'stats' => [
                    'views' => $discussion->views_count,
                    'replies' => $discussion->replies_count,
                    'likes' => $discussion->likes_count,
                ],
            ]
        ]);
    }

    public function update(Request $request, Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        $request->validate([
            'title' => 'sometimes|string|min:5|max:255',
            'content' => 'sometimes|string|min:10',
            'lesson_id' => 'nullable|exists:lessons,id',
            'tags' => 'nullable|array',
        ]);

        try {
            $this->discussionService->updateDiscussion(
                $discussion,
                $request->all(),
                auth()->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Discussion updated successfully',
                'data' => new DiscussionResource($discussion->fresh())
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        try {
            $this->discussionService->deleteDiscussion($discussion, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Discussion deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function reply(Request $request, Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        $request->validate([
            'content' => 'required|string|min:2',
        ]);

        try {
            $reply = $this->discussionService->addReply(
                $discussion,
                $request->content,
                auth()->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Reply added successfully',
                'data' => new DiscussionReplyResource($reply)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function vote(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        $voted = $discussion->toggleVote(auth()->id());

        return response()->json([
            'success' => true,
            'message' => $voted ? 'Vote added' : 'Vote removed',
            'data' => [
                'likes_count' => $discussion->fresh()->likes_count,
                'voted' => $voted,
            ]
        ]);
    }

    public function markSolution(Request $request, Course $course, int $discussionId, int $replyId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        $reply = $discussion->replies()->find($replyId);

        if (!$reply) {
            return response()->json([
                'success' => false,
                'message' => 'Reply not found'
            ], 404);
        }

        try {
            $this->discussionService->markAsSolution($reply, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Reply marked as solution'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function pin(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        try {
            $this->discussionService->pinDiscussion($discussion, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Discussion pinned successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function unpin(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        try {
            $this->discussionService->unpinDiscussion($discussion, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Discussion unpinned successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function lock(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        try {
            $this->discussionService->lockDiscussion($discussion, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Discussion locked successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function unlock(Course $course, int $discussionId): JsonResponse
    {
        $discussion = $this->discussionService->getDiscussion($discussionId);

        if (!$discussion || $discussion->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion not found'
            ], 404);
        }

        try {
            $this->discussionService->unlockDiscussion($discussion, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Discussion unlocked successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function stats(Course $course): JsonResponse
    {
        $stats = $this->discussionService->getStats($course->id);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
