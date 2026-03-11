<?php

namespace App\Exceptions\Discussion;

use Exception;

class DiscussionNotFoundException extends Exception
{
    protected $message = 'Diskusi tidak ditemukan.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
