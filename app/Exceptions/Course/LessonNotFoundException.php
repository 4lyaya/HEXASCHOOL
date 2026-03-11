<?php

namespace App\Exceptions\Course;

use Exception;

class LessonNotFoundException extends Exception
{
    protected $message = 'Lesson tidak ditemukan.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
