<?php

namespace TheLabDev\AzamPay\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AzamPayCallbackReceived
{
    use Dispatchable, SerializesModels;

    public function __construct(public array $payload) {}
}
