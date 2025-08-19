<?php

namespace TheLabDev\AzamPay\Exceptions;

use Exception;

class AzamPayException extends Exception
{
    public function __construct(
        string $message,
        public int $status = 0,
        public ?array $body = null
    ) {
        parent::__construct($message, $status);
    }
}
