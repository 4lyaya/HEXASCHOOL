<?php

namespace App\Exceptions\Course;

use Exception;

class AlreadyEnrolledException extends Exception
{
    protected $message = 'Anda sudah terdaftar di course ini.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
