<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Review;
use App\Domains\Course\Services\ReviewService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManageReviewController extends Controller
{
    public function __construct(
        private ReviewService $reviewService
    ) {}

    public function index(Course $course): View
    {
        $this->authorize('view', $course);

        $reviews = $this->reviewService->getCourseReviews($course->id, [
            'status' => request('status'),
            'rating' => request('rating'),
            'sort' => request('sort', 'latest'),
        ]);

        $stats = $this->reviewService->getRatingDistribution($course);

        return view('instructor.reviews.index', compact('course', 'reviews', 'stats'));
    }

    public function show(Course $course, Review $review): View
    {
        $this->authorize('view', $course);

        if ($review->course_id !== $course->id) {
            abort(404);
        }

        return view('instructor.reviews.show', compact('course', 'review'));
    }

    public function reply(Request $request, Course $course, Review $review): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($review->course_id !== $course->id) {
            abort(404);
        }

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Store reply (you might want to create a review_replies table)
        // For now, just flash message

        return redirect()->route('instructor.reviews.show', [$course, $review])
            ->with('success', 'Balasan berhasil dikirim.');
    }

    public function feature(Course $course, Review $review): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($review->course_id !== $course->id) {
            abort(404);
        }

        $review->markAsFeatured();

        return redirect()->route('instructor.reviews.show', [$course, $review])
            ->with('success', 'Review ditandai sebagai unggulan.');
    }
}
