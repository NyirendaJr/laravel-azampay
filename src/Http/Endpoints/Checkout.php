<?php

namespace TheLabDev\AzamPay\Http\Endpoints;

use TheLabDev\AzamPay\Http\AzamPayClient;
use TheLabDev\AzamPay\Exceptions\AzamPayException;

class Checkout
{
    public function __construct(protected AzamPayClient $client) {}

    /** Mobile money checkout */
    public function mno(array $payload): array
    {
        $resp = $this->client->withAuth()->post(
            $this->client->endpoint('mno_checkout', []),
            $payload
        );
        return $this->handle($resp);
    }

    /** Bank checkout */
    public function bank(array $payload): array
    {
        $resp = $this->client->withAuth()->post(
            $this->client->endpoint('bank_checkout', []),
            $payload
        );
        return $this->handle($resp);
    }

    /** Hosted checkout (if available for your account) */
    public function postCheckout(array $payload): array
    {
        $resp = $this->client->withAuth()->post(
            $this->client->endpoint('hosted_checkout', []),
            $payload
        );
        return $this->handle($resp);
    }

    /** Transaction status by reference */
    public function transactionStatus(string $reference): array
    {
        $resp = $this->client->withAuth()->get(
            $this->client->endpoint('transaction_status', ['reference' => $reference])
        );
        return $this->handle($resp);
    }

    protected function handle($resp): array
    {
        if (! $resp->successful()) {
            throw new AzamPayException('AzamPay checkout error', $resp->status(), $resp->json());
        }
        return $resp->json();
    }
}
