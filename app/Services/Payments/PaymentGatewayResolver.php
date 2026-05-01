<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGateway;
use InvalidArgumentException;

class PaymentGatewayResolver
{
    /**
     * @var array<string, PaymentGateway>
     */
    private array $gateways = [];

    /**
     * @param  iterable<PaymentGateway>  $gateways
     */
    public function __construct(iterable $gateways)
    {
        foreach ($gateways as $gateway) {
            $this->gateways[$gateway->key()] = $gateway;
        }
    }

    public function resolve(string $gateway): PaymentGateway
    {
        return $this->gateways[$gateway]
            ?? throw new InvalidArgumentException("Unsupported payment gateway [{$gateway}].");
    }

    /**
     * @return list<string>
     */
    public function available(): array
    {
        return array_keys($this->gateways);
    }
}
