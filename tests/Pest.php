<?php

use Orchestra\Testbench\TestCase;
use TheLabDev\AzamPay\AzamPayServiceProvider;


function getAppConfig($app)
{
    $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
    $app['config']->set('azampay', [
        'environment' => 'sandbox',
        'app_name' => 'demo-app',
        'client_id' => 'client-123',
        'client_secret' => 'secret-456',
        'api_key' => 'api-key-789',
        'base_urls' => [
            'sandbox' => [
                'auth' => 'https://authenticator-sandbox.azampay.co.tz',
                'api'  => 'https://sandbox.azampay.co.tz',
            ],
            'production' => [
                'auth' => 'https://authenticator.azampay.co.tz',
                'api'  => 'https://api.azampay.co.tz',
            ],
        ],
        'endpoints' => [
            'token'              => '/AppRegistration/GenerateToken',
            'mno_checkout'       => '/azampay/mno/checkout',
            'bank_checkout'      => '/azampay/bank/checkout',
            'hosted_checkout'    => '/checkout/initiate',
            'transaction_status' => '/checkout/transactions/{reference}',
            'partners'           => '/api/v1/Partner/GetPaymentPartners',
        ],
        'cache_token_for_minutes' => 50,
        'webhook' => [
            'enabled' => true,
            'path' => '/api/azampay/checkout/callback',
            'signature_header' => '',
            'secret' => '',
        ],
    ]);
}

class PackageTestCase extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [AzamPayServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app)
    {
        getAppConfig($app);
    }
}
