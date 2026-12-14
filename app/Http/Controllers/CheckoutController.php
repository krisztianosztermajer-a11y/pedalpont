<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

class CheckoutController extends Controller
{
    public function create()
    {
        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }

        return view('checkout.create', ['items' => $items, 'total' => Cart::total()]);
    }

    public function store(Request $request)
    {
        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'postal_code' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENTS))],
        ]);

        try {
            $order = DB::transaction(function () use ($items, $data, $request) {
                $lines = [];
                $total = 0;

                foreach ($items as $item) {
                    $product = Product::active()->lockForUpdate()->find($item->product->id);
                    if (! $product || $product->stock < $item->quantity) {
                        throw new RuntimeException('A(z) '.$item->product->name.' termékből nincs elegendő készlet. Frissítsd a kosarat.');
                    }
                    $lines[] = [$product, $item->quantity];
                    $total += $product->price * $item->quantity;
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_number' => 'MB'.date('ymd').strtoupper(bin2hex(random_bytes(3))),
                    'customer_name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'postal_code' => $data['postal_code'],
                    'city' => $data['city'],
                    'address' => $data['address'],
                    'note' => $data['note'] ?? null,
                    'payment_method' => $data['payment_method'],
                    'total' => $total,
                ]);

                foreach ($lines as [$product, $qty]) {
                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => $qty,
                        'line_total' => $product->price * $qty,
                    ]);
                    $product->decrement('stock', $qty);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        Cart::clear();

        return redirect()->route('checkout.success')->with('last_order', $order->order_number);
    }

    public function success(Request $request)
    {
        $number = $request->session()->get('last_order');

        if (! $number) {
            return redirect()->route('account');
        }

        return view('checkout.success', ['number' => $number]);
    }
}
