<?php

namespace App\Exceptions\Course;

use Exception;

class CourseNotPublishedException extends Exception
{
    protected $message = 'Course belum dipublikasikan.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
