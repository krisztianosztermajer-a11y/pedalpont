<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['products', 'orders'], true) ? $request->query('tab') : 'overview';

        $data = ['tab' => $tab];

        if ($tab === 'overview') {
            $data['stats'] = [
                'products' => Product::active()->count(),
                'orders' => Order::count(),
                'new' => Order::where('status', 'new')->count(),
                'revenue' => (int) Order::where('status', '!=', 'cancelled')->sum('total'),
                'lowStock' => Product::active()->where('stock', '<=', 3)->count(),
            ];
            $data['recent'] = Order::latest()->take(5)->get();
        } elseif ($tab === 'products') {
            $data['products'] = Product::latest()->get();
            $data['edit'] = $request->filled('edit') ? Product::find($request->query('edit')) : null;
        } else {
            $data['orders'] = Order::with('items')->latest()->get();
        }

        return view('admin.index', $data);
    }

    public function saveProduct(Request $request, ?Product $product = null)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'sku' => ['nullable', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);
        $data['active'] = $product ? $request->boolean('active') : true;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = Str::random(32).'.'.$file->extension();
            Storage::disk('uploads')->putFileAs('', $file, $name);

            if ($product?->image) {
                Storage::disk('uploads')->delete($product->image);
            }
            $data['image'] = $name;
        } else {
            unset($data['image']);
        }

        $product ? $product->update($data) : Product::create($data);

        return redirect()->route('admin', ['tab' => 'products'])->with('success', 'A termék adatai elmentve.');
    }

    /** A terméket csak inaktiváljuk, hogy a korábbi rendelések adatai megmaradjanak. */
    public function deactivateProduct(Product $product)
    {
        $product->update(['active' => false]);

        return redirect()->route('admin', ['tab' => 'products'])
            ->with('success', 'A termék inaktiválva lett. A korábbi rendelések adatai megmaradnak.');
    }

    public function orderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $order->update(['status' => $request->input('status')]);

        return redirect()->route('admin', ['tab' => 'orders'])->with('success', 'A rendelés állapota frissült.');
    }
}
