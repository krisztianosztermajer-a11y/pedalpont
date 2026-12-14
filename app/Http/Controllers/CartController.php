<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index', ['items' => Cart::items(), 'total' => Cart::total()]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::active()->find($data['product_id']);

        if (! $product || $product->stock < 1) {
            return redirect()->route('cart')->with('error', 'A termék jelenleg nem elérhető.');
        }

        $current = (int) session("cart.{$product->id}", 0);
        session()->put("cart.{$product->id}", min($current + ($data['quantity'] ?? 1), $product->stock));

        return redirect()->route('cart')->with('success', 'A termék a kosárba került.');
    }

    public function update(Request $request)
    {
        $quantities = (array) $request->input('qty', []);
        $products = Product::active()->whereIn('id', array_keys($quantities))->get()->keyBy('id');

        foreach ($quantities as $id => $qty) {
            $product = $products->get((int) $id);
            $qty = $product ? min((int) $qty, $product->stock) : 0;

            if ($qty <= 0) {
                session()->forget("cart.{$id}");
            } else {
                session()->put("cart.{$id}", $qty);
            }
        }

        return redirect()->route('cart')->with('success', 'A kosár frissítve lett.');
    }

    public function remove(int $product)
    {
        session()->forget("cart.{$product}");

        return redirect()->route('cart')->with('success', 'A termék eltávolítva a kosárból.');
    }
}
