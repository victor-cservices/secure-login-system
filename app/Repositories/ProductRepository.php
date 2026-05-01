<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Product::query()
            ->latest()
            ->paginate($perPage);
    }

    public function latest(int $limit = 6): Collection
    {
        return Product::query()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function allOrderedByName(): Collection
    {
        return Product::query()
            ->orderBy('name')
            ->get();
    }

    public function count(): int
    {
        return Product::query()->count();
    }

    /**
     * @param  array{sku: string, name: string, description: string|null, image_path?: string|null, price: string, stock: int, is_active: bool}  $attributes
     */
    public function create(array $attributes): Product
    {
        return Product::create($attributes);
    }

    /**
     * @param  array{sku: string, name: string, description: string|null, image_path?: string|null, price: string, stock: int, is_active: bool}  $attributes
     */
    public function update(Product $product, array $attributes): bool
    {
        return $product->update($attributes);
    }

    public function delete(Product $product): ?bool
    {
        return $product->delete();
    }
}
