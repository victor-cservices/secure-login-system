<?php

namespace App\Data;

readonly class ProductCommentData
{
    public function __construct(
        public int $productId,
        public string $body,
    ) {}

    /**
     * @param  array{product_id: int|string, body: string}  $validated
     */
    public static function fromValidated(array $validated): self
    {
        return new self(
            productId: (int) $validated['product_id'],
            body: $validated['body'],
        );
    }

    /**
     * @return array{product_id: int, user_id: int, body: string}
     */
    public function toPersistenceArray(int $userId): array
    {
        return [
            'product_id' => $this->productId,
            'user_id' => $userId,
            'body' => $this->body,
        ];
    }
}
