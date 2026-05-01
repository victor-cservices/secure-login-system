<?php

namespace App\Data;

use Illuminate\Http\UploadedFile;

readonly class ProductData
{
    public function __construct(
        public string $sku,
        public string $name,
        public ?string $description,
        public ?UploadedFile $image,
        public string $price,
        public int $stock,
        public bool $isActive,
    ) {}

    /**
     * @param  array{sku: string, name: string, description?: string|null, image?: UploadedFile|null, price: numeric-string|float|int, stock: int|string, is_active?: mixed}  $validated
     */
    public static function fromValidated(array $validated, bool $isActive): self
    {
        return new self(
            sku: $validated['sku'],
            name: $validated['name'],
            description: $validated['description'] ?? null,
            image: $validated['image'] ?? null,
            price: number_format((float) $validated['price'], 2, '.', ''),
            stock: (int) $validated['stock'],
            isActive: $isActive,
        );
    }

    /**
     * @return array{sku: string, name: string, description: string|null, price: string, stock: int, is_active: bool}
     */
    public function toPersistenceArray(): array
    {
        return [
            'sku' => $this->sku,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_active' => $this->isActive,
        ];
    }
}
