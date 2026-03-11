<?php

namespace App\Exceptions\Course;

use Exception;

class EnrollmentNotFoundException extends Exception
{
    protected $message = 'Pendaftaran course tidak ditemukan.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
