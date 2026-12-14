@extends('layouts.app')
@section('title', $product->name)
@section('content')
<main class="container">
    <a class="text-link" href="{{ route('home') }}">← Vissza a termékekhez</a>
    <div class="detail-grid">
        <div class="detail-image"><img src="{{ $product->image_url }}" alt="{{ $product->name }}"></div>
        <div class="detail-info">
            <p class="eyebrow">{{ $product->category }}</p>
            <h1>{{ $product->name }}</h1>
            <p class="sku">Cikkszám: {{ $product->sku ?: '—' }}</p>
            <p>{!! nl2br(e($product->description)) !!}</p>
            <strong class="detail-price">{{ money($product->price) }}</strong>
            <p class="{{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">{{ $product->stock > 0 ? 'Készleten: '.$product->stock.' db' : 'Jelenleg nem elérhető' }}</p>
            @if ($product->stock > 0)
                <form class="add-form" method="post" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label>Mennyiség <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1"></label>
                    <button class="btn">Kosárba teszem</button>
                </form>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="related">
            <h2>Hasonló termékek</h2>
            <div class="product-grid">
                @foreach ($related as $rel)
                    @include('shop._card', ['product' => $rel])
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
