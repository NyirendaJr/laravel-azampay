<?php


use Illuminate\Support\Facades\Http;
use TheLabDev\AzamPay\Facades\AzamPay;
use TheLabDev\AzamPay\Http\AzamPayClient;

// Use the custom PackageTestCase to ensure provider and config are loaded
uses(\PackageTestCase::class);

it('generates token and caches it, then performs MNO checkout', function () {
    // Fake auth then API
    Http::fake([
        'authenticator-sandbox.azampay.co.tz/*' => Http::response(['data' => ['accessToken' => 'TOKEN123']], 200),
        'sandbox.azampay.co.tz/azampay/mno/checkout' => Http::response(['status' => 'PENDING', 'reference' => 'ORD-10045'], 200),
    ]);

    $resp = AzamPay::mnoCheckout([
        'amount'        => 1000,
        'currency'      => 'TZS',
        'accountNumber' => '0712345678',
        'externalId'    => 'ORD-10045',
        'provider'      => 'Mpesa',
    ]);

    expect($resp)->toHaveKey('status', 'PENDING');

    // Ensure Authorization header was set
    Http::assertSent(function ($request) {
        return $request->hasHeader('Authorization', 'Bearer TOKEN123')
            && $request->hasHeader('x-api-key', 'api-key-789');
    });
});

it('calls bank checkout with proper endpoint', function () {
    Http::fake([
        'authenticator-sandbox.azampay.co.tz/*' => Http::response(['accessToken' => 'TOKEN456'], 200),
        'sandbox.azampay.co.tz/azampay/bank/checkout' => Http::response(['ok' => true], 200),
    ]);

    $resp = AzamPay::bankCheckout([
        'amount' => 2000,
        'provider' => 'CRDB',
        'referenceId' => 'ORD-2',
    ]);

    expect($resp)->toHaveKey('ok', true);
});

it('fetches partners', function () {
    Http::fake([
        'authenticator-sandbox.azampay.co.tz/*' => Http::response(['accessToken' => 'TOKP'], 200),
        'sandbox.azampay.co.tz/api/v1/Partner/GetPaymentPartners' => Http::response(['partners' => [['name' => 'Mpesa']]], 200),
    ]);

    $resp = AzamPay::partnersList();
    expect($resp['partners'][0]['name'])->toBe('Mpesa');
});
