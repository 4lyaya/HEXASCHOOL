<?php

namespace App\Exceptions\Discussion;

use Exception;

class ReplyNotFoundException extends Exception
{
    protected $message = 'Balasan tidak ditemukan.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
