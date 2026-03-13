<?php

namespace App\Http\Controllers\Api\V1;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Services\ReviewService;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(
        private ReviewService $reviewService
    ) {}

    public function index(Request $request, Course $course): JsonResponse
    {
        $filters = $request->only(['rating', 'sort', 'verified']);
        $reviews = $this->reviewService->getCourseReviews($course->id, $filters);

        return response()->json([
            'success' => true,
            'data' => ReviewResource::collection($reviews),
            'meta' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
            ]
        ]);
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'content' => 'required|string|min:10|max:2000',
            'pros' => 'nullable|array|max:5',
            'cons' => 'nullable|array|max:5',
        ]);

        try {
            $review = $this->reviewService->createReview(
                auth()->user(),
                $course,
                $request->all()
            );

            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully. It will be published after moderation.',
                'data' => new ReviewResource($review)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show(Course $course, int $reviewId): JsonResponse
    {
        $review = $this->reviewService->getReview($reviewId);

        if (!$review || $review->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ReviewResource($review)
        ]);
    }

    public function update(Request $request, Course $course, int $reviewId): JsonResponse
    {
        $review = $this->reviewService->getReview($reviewId);

        if (!$review || $review->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        if ($review->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'rating' => 'sometimes|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'content' => 'sometimes|string|min:10|max:2000',
        ]);

        try {
            $this->reviewService->updateReview($review, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully',
                'data' => new ReviewResource($review->fresh())
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy(Course $course, int $reviewId): JsonResponse
    {
        $review = $this->reviewService->getReview($reviewId);

        if (!$review || $review->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        if ($review->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $this->reviewService->deleteReview($review);

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully'
        ]);
    }

    public function helpful(Course $course, int $reviewId): JsonResponse
    {
        $review = $this->reviewService->getReview($reviewId);

        if (!$review || $review->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        $this->reviewService->markAsHelpful($review);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your feedback'
        ]);
    }

    public function report(Course $course, int $reviewId): JsonResponse
    {
        $review = $this->reviewService->getReview($reviewId);

        if (!$review || $review->course_id !== $course->id) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        $this->reviewService->reportReview($review);

        return response()->json([
            'success' => true,
            'message' => 'Review reported to moderators'
        ]);
    }

    public function canReview(Course $course): JsonResponse
    {
        $status = $this->reviewService->canReview(auth()->user(), $course);

        return response()->json([
            'success' => true,
            'data' => $status
        ]);
    }

    public function stats(Course $course): JsonResponse
    {
        $stats = $this->reviewService->getRatingDistribution($course);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}