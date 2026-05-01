<?php

namespace App\Services;

use App\Data\ProductData;
use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(
        private readonly ProductRepository $products,
    ) {}

    public function createProduct(ProductData $data): Product
    {
        $attributes = $data->toPersistenceArray();
        $attributes['image_path'] = $this->storeImage($data);

        return $this->products->create($attributes);
    }

    public function updateProduct(Product $product, ProductData $data): bool
    {
        $attributes = $data->toPersistenceArray();

        if ($data->image) {
            $this->deleteImage($product->image_path);
            $attributes['image_path'] = $this->storeImage($data);
        }

        return $this->products->update($product, $attributes);
    }

    public function deleteProduct(Product $product): ?bool
    {
        $this->deleteImage($product->image_path);

        return $this->products->delete($product);
    }

    private function storeImage(ProductData $data): ?string
    {
        return $data->image?->store('products', 'public');
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
