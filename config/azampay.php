<?php

return [
    // sandbox | production
    'environment' => env('AZAMPAY_ENV', 'sandbox'),

    'app_name'      => env('AZAMPAY_APP_NAME', ''),
    'client_id'     => env('AZAMPAY_CLIENT_ID', ''),
    'client_secret' => env('AZAMPAY_CLIENT_SECRET', ''),
    'api_key'       => env('AZAMPAY_API_KEY', ''), // x-api-key

    // Base URLs for both auth and api.
    'base_urls' => [
        'sandbox' => [
            'auth' => env('AZAMPAY_AUTH_SANDBOX', 'https://authenticator-sandbox.azampay.co.tz'),
            'api'  => env('AZAMPAY_API_SANDBOX',  'https://sandbox.azampay.co.tz'),
        ],
        'production' => [
            'auth' => env('AZAMPAY_AUTH_PROD', 'https://authenticator.azampay.co.tz'),
            'api'  => env('AZAMPAY_API_PROD',  'https://api.azampay.co.tz'),
        ],
    ],

    // Specific endpoint paths (override if your portal differs)
    'endpoints' => [
        // Auth
        'token'                => env('AZAMPAY_TOKEN_PATH', '/AppRegistration/GenerateToken'),
        // Checkout
        'mno_checkout'         => env('AZAMPAY_MNO_CHECKOUT_PATH',  '/azampay/mno/checkout'),
        'bank_checkout'        => env('AZAMPAY_BANK_CHECKOUT_PATH', '/azampay/bank/checkout'),
        'hosted_checkout'      => env('AZAMPAY_HOSTED_CHECKOUT_PATH', '/checkout/initiate'),
        'transaction_status'   => env('AZAMPAY_TX_STATUS_PATH', '/checkout/transactions/{reference}'),
        // Partners
        'partners'             => env('AZAMPAY_PARTNERS_PATH', '/api/v1/Partner/GetPaymentPartners'),
    ],

    // Cache token for N minutes
    'cache_token_for_minutes' => env('AZAMPAY_CACHE_TOKEN_MINUTES', 50),

    // Webhook
    'webhook' => [
        'enabled' => env('AZAMPAY_WEBHOOK_ENABLED', true),
        'path' => env('AZAMPAY_WEBHOOK_PATH', '/api/azampay/checkout/callback'),
        'signature_header' => env('AZAMPAY_SIGNATURE_HEADER', ''),
        'secret' => env('AZAMPAY_WEBHOOK_SECRET', ''),
    ],
];
