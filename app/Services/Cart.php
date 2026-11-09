<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

final class Cart
{
    public const KEY = 'cart';

    public const DEFAULT_WEIGHT_GRAMS = 500;

    /**
     * @return Collection<int, array{product:Product,quantity:int,variant:?string,subtotal:int}>
     */
    public function items(): Collection
    {
        $cart = session()->get(self::KEY, []);

        if (! is_array($cart) || $cart === []) {
            return collect();
        }

        return Product::query()
            ->where('is_active', true)
            ->whereIn('id', array_map('intval', array_keys($cart)))
            ->get()
            ->map(function (Product $product) use ($cart): array {
                $id = (string) $product->id;
                $quantity = (int) ($cart[$id]['quantity'] ?? 1);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'variant' => $cart[$id]['variant'] ?? null,
                    'subtotal' => $product->price * $quantity,
                ];
            })
            ->values();
    }

    public function subtotal(?Collection $items = null): int
    {
        return ($items ?? $this->items())->sum(fn (array $item): int => $item['subtotal']);
    }

    public function count(?Collection $items = null): int
    {
        return ($items ?? $this->items())->sum(fn (array $item): int => $item['quantity']);
    }

    public function totalWeightGrams(?Collection $items = null): int
    {
        return (int) ($items ?? $this->items())->sum(
            fn (array $item): int => ((int) ($item['product']->weight_grams ?: self::DEFAULT_WEIGHT_GRAMS)) * $item['quantity']
        );
    }
}
