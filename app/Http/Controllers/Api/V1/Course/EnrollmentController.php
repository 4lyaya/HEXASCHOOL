<?php

namespace App\Http\Controllers\Api\V1\Course;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Services\EnrollmentService;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollmentService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $status = $request->get('status');

        $enrollments = $this->enrollmentService->getUserEnrollments($user, $status);

        return response()->json([
            'success' => true,
            'data' => EnrollmentResource::collection($enrollments),
            'meta' => [
                'current_page' => $enrollments->currentPage(),
                'last_page' => $enrollments->lastPage(),
                'per_page' => $enrollments->perPage(),
                'total' => $enrollments->total(),
            ]
        ]);
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        try {
            $enrollment = $this->enrollmentService->enroll($request->user(), $course);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mendaftar course',
                'data' => new EnrollmentResource($enrollment)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show(Request $request, Course $course): JsonResponse
    {
        $enrollment = $this->enrollmentService->getUserEnrollment($request->user(), $course);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum terdaftar di course ini'
            ], 404);
        }

        $details = $this->enrollmentService->getProgressDetails($enrollment);

        return response()->json([
            'success' => true,
            'data' => [
                'enrollment' => new EnrollmentResource($enrollment),
                'progress' => $details
            ]
        ]);
    }

    public function destroy(Request $request, Course $course): JsonResponse
    {
        $enrollment = $this->enrollmentService->getUserEnrollment($request->user(), $course);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran tidak ditemukan'
            ], 404);
        }

        try {
            $this->enrollmentService->cancelEnrollment($enrollment);

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran berhasil dibatalkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
