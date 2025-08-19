<?php

namespace TheLabDev\AzamPay\Http\Endpoints;

use TheLabDev\AzamPay\Http\AzamPayClient;
use TheLabDev\AzamPay\Exceptions\AzamPayException;

class Partners
{
    public function __construct(protected AzamPayClient $client) {}

    public function list(): array
    {
        $resp = $this->client->withAuth()->get(
            $this->client->endpoint('partners', [])
        );
        if (! $resp->successful()) {
            throw new AzamPayException('Unable to fetch partners', $resp->status(), $resp->json());
        }
        return $resp->json();
    }
}
