<?php

namespace App\Contracts\Payments;

use App\Data\Payments\PaymentResultData;
use App\Models\Product;
use App\Models\User;

interface PaymentGateway
{
    public function key(): string;

    public function charge(Product $product, User $payer, int $quantity): PaymentResultData;
}
