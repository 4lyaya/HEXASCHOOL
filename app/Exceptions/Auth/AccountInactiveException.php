<?php
// app/Exceptions/Auth/AccountInactiveException.php

namespace App\Exceptions\Auth;

use Exception;

class AccountInactiveException extends Exception
{
    protected $message = 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
