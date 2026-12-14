<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    private const SORTS = [
        'new' => ['created_at', 'desc', 'Legújabbak'],
        'price_asc' => ['price', 'asc', 'Ár: növekvő'],
        'price_desc' => ['price', 'desc', 'Ár: csökkenő'],
        'name' => ['name', 'asc', 'Név szerint'],
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $sort = array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'new';
        [$column, $direction] = self::SORTS[$sort];

        $products = Product::active()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy($column, $direction)
            ->paginate(12)
            ->withQueryString();

        $categories = Product::active()
            ->selectRaw('category, count(*) as n')
            ->groupBy('category')->orderBy('category')->get();

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'sort' => $sort,
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->active, 404, 'A termék nem található.');

        $related = Product::active()->where('category', $product->category)
            ->whereKeyNot($product->id)->inRandomOrder()->take(4)->get();

        return view('shop.show', compact('product', 'related'));
    }
}
