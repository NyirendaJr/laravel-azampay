<?php

namespace TheLabDev\AzamPay\Facades;

use Illuminate\Support\Facades\Facade;
use TheLabDev\AzamPay\Http\AzamPayClient;

/** @method static array mnoCheckout(array $payload)
 *  @method static array bankCheckout(array $payload)
 *  @method static array postCheckout(array $payload)
 *  @method static array transactionStatus(string $reference)
 *  @method static array partnersList()
 */
class AzamPay extends Facade
{
    protected static function getFacadeAccessor()
    {
        return AzamPayClient::class;
    }
}
