# Laravel AzamPay

[![Latest Version on Packagist](https://img.shields.io/packagist/v/thelabdev/laravel-azampay.svg?style=flat-square)](https://packagist.org/packages/thelabdev/laravel-azampay)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/thelabdev/laravel-azampay/tests.yml?branch=main&style=flat-square)](https://github.com/thelabdev/laravel-azampay/actions)
[![Total Downloads](https://img.shields.io/packagist/dt/thelabdev/laravel-azampay.svg?style=flat-square)](https://packagist.org/packages/thelabdev/laravel-azampay)
[![License](https://img.shields.io/badge/license-MIT-blue.svg?style=flat-square)](LICENSE)

A clean Laravel 11 package for integrating **AzamPay** (Tanzania): token generation, MNO & Bank checkout, hosted checkout, partners list, and a ready webhook event.

> **Sandbox endpoints used by default**
>
> - Generate Token: `POST https://authenticator-sandbox.azampay.co.tz/AppRegistration/GenerateToken`
> - MNO Checkout: `POST https://sandbox.azampay.co.tz/azampay/mno/checkout`
> - Bank Checkout: `POST https://sandbox.azampay.co.tz/azampay/bank/checkout`
> - Partners: `GET https://sandbox.azampay.co.tz/api/v1/Partner/GetPaymentPartners`

## Installation

```bash
composer require thelabdev/laravel-azampay
php artisan vendor:publish --tag=azampay-config
```

## Configuration

```env
AZAMPAY_ENV=sandbox
AZAMPAY_APP_NAME=your_app_name
AZAMPAY_CLIENT_ID=xxxx-xxxx
AZAMPAY_CLIENT_SECRET=xxxxxxxx
AZAMPAY_API_KEY=your_x_api_key

# Webhook (optional)
AZAMPAY_WEBHOOK_ENABLED=true
AZAMPAY_WEBHOOK_PATH=/api/azampay/checkout/callback
AZAMPAY_SIGNATURE_HEADER= # e.g. X-AZP-Signature (if provided)
AZAMPAY_WEBHOOK_SECRET=   # your verification secret
```

## Usage

```php
use AzamPay;

// MNO checkout (Mpesa, TigoPesa, AirtelMoney, HaloPesa, AzamPesa)
$response = AzamPay::mnoCheckout([
    'amount'        => 5000,
    'currency'      => 'TZS',
    'accountNumber' => '07XXXXXXXX', // MSISDN
    'externalId'    => 'ORD-10045',
    'provider'      => 'Mpesa',
]);

// Bank checkout (CRDB / NMB)
$response = AzamPay::bankCheckout([
    'amount'                => 10000,
    'currencyCode'          => 'TZS',
    'merchantAccountNumber' => '0123456789',
    'merchantMobileNumber'  => '07XXXXXXXX',
    'merchantName'          => 'John Doe',
    'otp'                   => '1234',
    'provider'              => 'CRDB',
    'referenceId'           => 'ORD-10045',
]);

// Hosted checkout (if enabled on your account)
$response = AzamPay::postCheckout([
    'appName'            => config('azampay.app_name'),
    'clientId'           => config('azampay.client_id'),
    'vendorId'           => 'your_vendor_id',
    'language'           => 'en',
    'currency'           => 'TZS',
    'externalId'         => 'ORD-10045',
    'requestOrigin'      => 'yourdomain.tld',
    'redirectFailURL'    => 'https://yourdomain.tld/checkout/fail',
    'redirectSuccessURL' => 'https://yourdomain.tld/checkout/success',
    'vendorName'         => 'Your Store',
    'amount'             => 15000,
]);

// Partners
$partners = AzamPay::partnersList();
```

### Webhook

This package registers an API route defined by `AZAMPAY_WEBHOOK_PATH`. It fires the `TheLabDev\AzamPay\Events\AzamPayCallbackReceived` event with the full payload. Add a listener to update your order state.

```php
// in App\Providers\EventServiceProvider
protected $listen = [
    \TheLabDev\AzamPay\Events\AzamPayCallbackReceived::class => [
        \App\Listeners\HandleAzamPayCallback::class,
    ],
];
```

## Testing

```
composer test
```

## Security

Please disclose responsibly via private channels. Do not open public issues with credentials.

## License

MIT © TheLabDev
