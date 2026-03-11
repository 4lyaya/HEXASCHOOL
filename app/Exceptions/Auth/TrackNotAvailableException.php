<?php
// app/Exceptions/Auth/TrackNotAvailableException.php

namespace App\Exceptions\Auth;

use Exception;

class TrackNotAvailableException extends Exception
{
    protected $message = 'Jalur karir tidak tersedia.';

    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}
