<?php

namespace App\Http\Controllers\Api\V1\Course;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Services\CourseService;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(
        private CourseService $courseService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['track_id', 'level', 'is_free', 'sort']);

        $courses = $this->courseService->getPublishedCourses($filters);

        return response()->json([
            'success' => true,
            'data' => CourseResource::collection($courses),
            'meta' => [
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
                'per_page' => $courses->perPage(),
                'total' => $courses->total(),
            ]
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $course = $this->courseService->getCourseBySlug($slug);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new CourseResource($course->load(['track', 'instructor', 'sections.lessons']))
        ]);
    }

    public function featured(): JsonResponse
    {
        $courses = $this->courseService->getFeaturedCourses(6);

        return response()->json([
            'success' => true,
            'data' => CourseResource::collection($courses)
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'keyword' => 'required|string|min:2'
        ]);

        $filters = $request->only(['track_id']);
        $courses = $this->courseService->searchCourses($request->keyword, $filters);

        return response()->json([
            'success' => true,
            'data' => CourseResource::collection($courses),
            'meta' => [
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
                'per_page' => $courses->perPage(),
                'total' => $courses->total(),
            ]
        ]);
    }

    public function byTrack(int $trackId, Request $request): JsonResponse
    {
        $filters = $request->only(['level', 'is_free', 'sort']);
        $courses = $this->courseService->getCoursesByTrack($trackId, $filters);

        return response()->json([
            'success' => true,
            'data' => CourseResource::collection($courses),
            'meta' => [
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
                'per_page' => $courses->perPage(),
                'total' => $courses->total(),
            ]
        ]);
    }
}
