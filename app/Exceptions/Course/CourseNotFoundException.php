<?php

namespace App\Exceptions\Course;

use Exception;

class CourseNotFoundException extends Exception
{
    protected $message = 'Course tidak ditemukan.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
