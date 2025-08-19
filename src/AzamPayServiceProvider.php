<?php

namespace TheLabDev\AzamPay;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use TheLabDev\AzamPay\Http\AzamPayClient;

class AzamPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/azampay.php', 'azampay');

        $this->app->singleton(AzamPayClient::class, function ($app) {
            $env = config('azampay.environment');
            $base = config("azampay.base_urls.{$env}");
            return new AzamPayClient(
                appName:      (string) config('azampay.app_name'),
                clientId:     (string) config('azampay.client_id'),
                clientSecret: (string) config('azampay.client_secret'),
                apiKey:       (string) config('azampay.api_key'),
                authBaseUrl:  (string) ($base['auth'] ?? ''),
                apiBaseUrl:   (string) ($base['api']  ?? ''),
                endpoints:    (array)  config('azampay.endpoints', []),
                cacheMinutes: (int)    config('azampay.cache_token_for_minutes', 50),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/azampay.php' => config_path('azampay.php'),
        ], 'azampay-config');

        if (config('azampay.webhook.enabled')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        }
    }
}
