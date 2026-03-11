<?php
// app/Exceptions/Auth/InvalidCredentialsException.php

namespace App\Exceptions\Auth;

use Exception;

class InvalidCredentialsException extends Exception
{
    protected $message = 'Email atau password salah.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
