<?php

namespace App\Services;

use App\Data\Payments\PaymentResultData;
use App\Models\Product;
use App\Models\User;
use App\Services\Payments\PaymentGatewayResolver;
use Illuminate\Validation\ValidationException;

class ProductPaymentService
{
    public function __construct(
        private readonly PaymentGatewayResolver $gateways,
    ) {}

    public function pay(Product $product, User $payer, string $gateway, int $quantity): PaymentResultData
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'product' => 'This product is not available for payment.',
            ]);
        }

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'The requested quantity is greater than the available stock.',
            ]);
        }

        return $this->gateways->resolve($gateway)->charge($product, $payer, $quantity);
    }
}
