<?php
// app/Exceptions/Auth/EmailNotVerifiedException.php

namespace App\Exceptions\Auth;

use Exception;

class EmailNotVerifiedException extends Exception
{
    protected $message = 'Email belum diverifikasi. Silakan cek email Anda.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
