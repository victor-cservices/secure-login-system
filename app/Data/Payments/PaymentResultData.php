<?php

namespace App\Data\Payments;

readonly class PaymentResultData
{
    public function __construct(
        public string $gateway,
        public string $status,
        public string $transactionId,
        public string $amount,
        public string $currency = 'PHP',
    ) {}

    /**
     * @return array{gateway: string, status: string, transaction_id: string, amount: string, currency: string}
     */
    public function toArray(): array
    {
        return [
            'gateway' => $this->gateway,
            'status' => $this->status,
            'transaction_id' => $this->transactionId,
            'amount' => $this->amount,
            'currency' => $this->currency,
        ];
    }
}
