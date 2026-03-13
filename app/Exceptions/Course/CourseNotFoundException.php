<?php
// app/Exceptions/Course/CourseNotFoundException.php

namespace App\Exceptions\Course;

use Exception;

class CourseNotFoundException extends Exception
{
    protected $message = 'Course tidak ditemukan';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(),
                'code' => 404
            ], 404);
        }

        return redirect()->route('courses.index')
            ->with('error', $this->getMessage());
    }
}
