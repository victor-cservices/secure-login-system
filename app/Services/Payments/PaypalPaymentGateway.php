<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGateway;
use App\Data\Payments\PaymentResultData;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

class PaypalPaymentGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'paypal';
    }

    public function charge(Product $product, User $payer, int $quantity): PaymentResultData
    {
        return new PaymentResultData(
            gateway: $this->key(),
            status: 'paid',
            transactionId: 'PAYPAL-'.Str::uuid(),
            amount: $this->amount($product, $quantity),
        );
    }

    private function amount(Product $product, int $quantity): string
    {
        return number_format((float) $product->price * $quantity, 2, '.', '');
    }
}
