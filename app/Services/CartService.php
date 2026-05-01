<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart.items';

    /**
     * @return array<int, int>
     */
    public function items(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->items();
        $items[$product->id] = min(
            $product->stock,
            ($items[$product->id] ?? 0) + $quantity,
        );

        session([self::SESSION_KEY => $items]);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = $this->items();

        if ($quantity <= 0) {
            unset($items[$product->id]);
        } else {
            $items[$product->id] = min($product->stock, $quantity);
        }

        session([self::SESSION_KEY => $items]);
    }

    public function remove(Product $product): void
    {
        $items = $this->items();
        unset($items[$product->id]);

        session([self::SESSION_KEY => $items]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->items());
    }

    public function lines(): Collection
    {
        $items = $this->items();

        if ($items === []) {
            return collect();
        }

        return Product::query()
            ->whereIn('id', array_keys($items))
            ->orderBy('name')
            ->get()
            ->map(fn (Product $product): array => [
                'product' => $product,
                'quantity' => (int) ($items[$product->id] ?? 0),
                'subtotal' => number_format((float) $product->price * (int) ($items[$product->id] ?? 0), 2, '.', ''),
            ])
            ->filter(fn (array $line): bool => $line['quantity'] > 0)
            ->values();
    }

    public function total(): string
    {
        return number_format(
            $this->lines()->sum(fn (array $line): float => (float) $line['subtotal']),
            2,
            '.',
            '',
        );
    }
}
