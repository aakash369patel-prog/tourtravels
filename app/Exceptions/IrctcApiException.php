<?php

namespace App\Exceptions;

use Exception;

class IrctcApiException extends Exception
{
    public function __construct(
        string $message,
        public readonly ?int $httpStatus = null,
    ) {
        parent::__construct($message);
    }

    public function isQuotaExceeded(): bool
    {
        return stripos($this->message, 'quota') !== false
            || stripos($this->message, 'exceeded') !== false;
    }
}