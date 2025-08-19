<?php

namespace TheLabDev\AzamPay\Http;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use TheLabDev\AzamPay\Exceptions\AzamPayException;
use TheLabDev\AzamPay\Http\Endpoints\Checkout;
use TheLabDev\AzamPay\Http\Endpoints\Partners;

class AzamPayClient
{
    public function __construct(
        protected string $appName,
        protected string $clientId,
        protected string $clientSecret,
        protected string $apiKey,
        protected string $authBaseUrl,
        protected string $apiBaseUrl,
        protected array  $endpoints,
        protected int    $cacheMinutes = 50,
    ) {}

    public function httpAuth()
    {
        return Http::baseUrl($this->authBaseUrl)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
                'x-api-key'    => $this->apiKey,
            ]);
    }

    public function httpApi()
    {
        return Http::baseUrl($this->apiBaseUrl)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
                'x-api-key'    => $this->apiKey,
            ]);
    }

    public function token(): string
    {
        $key = 'azampay_token_' . md5($this->appName . '|' . $this->clientId);
        return Cache::remember($key, $this->cacheMinutes * 60, function () {
            $resp = $this->httpAuth()->post($this->endpoints['token'] ?? '/AppRegistration/GenerateToken', [
                'appName'      => $this->appName,
                'clientId'     => $this->clientId,
                'clientSecret' => $this->clientSecret,
            ]);

            if (! $resp->successful()) {
                throw new AzamPayException('Failed to obtain AzamPay token', $resp->status(), $resp->json());
            }

            $json  = $resp->json();
            $token = $json['data']['accessToken'] ?? $json['accessToken'] ?? $json['token'] ?? null;
            if (! $token) {
                throw new AzamPayException('AzamPay token missing in response', $resp->status(), $json);
            }
            return $token;
        });
    }

    public function withAuth()
    {
        return $this->httpApi()->withToken($this->token());
    }

    // Endpoints
    public function checkout(): Checkout
    {
        return new Checkout($this);
    }

    public function partners(): Partners
    {
        return new Partners($this);
    }

    // Convenience wrappers
    public function mnoCheckout(array $payload): array
    {
        return $this->checkout()->mno($payload);
    }

    public function bankCheckout(array $payload): array
    {
        return $this->checkout()->bank($payload);
    }

    public function postCheckout(array $payload): array
    {
        return $this->checkout()->postCheckout($payload);
    }

    public function transactionStatus(string $reference): array
    {
        return $this->checkout()->transactionStatus($reference);
    }

    public function partnersList(): array
    {
        return $this->partners()->list();
    }

    // Accessors used by endpoints
    public function endpoint(string $key, array $vars = []): string
    {
        $path = $this->endpoints[$key] ?? '';
        foreach ($vars as $k => $v) {
            $path = str_replace('{' . $k . '}', $v, $path);
        }
        return $path;
    }
}
