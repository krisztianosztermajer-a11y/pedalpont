<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/** Session-alapú kosár: a session 'cart' kulcsában termék-id => darabszám. */
class Cart
{
    public static function count(): int
    {
        return (int) array_sum(session('cart', []));
    }

    /** @return Collection<int, object{product: Product, quantity: int, line_total: int}> */
    public static function items(): Collection
    {
        $cart = session('cart', []);
        if (! $cart) {
            return collect();
        }

        $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)->map(function ($qty, $id) use ($products) {
            $product = $products->get((int) $id);
            if (! $product) {
                return null;
            }
            $quantity = min((int) $qty, $product->stock);

            return $quantity > 0 ? (object) [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => $product->price * $quantity,
            ] : null;
        })->filter()->values();
    }

    public static function total(): int
    {
        return (int) self::items()->sum('line_total');
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }
}
