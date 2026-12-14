@extends('layouts.app')
@section('title', $product->name)
@section('content')
<main class="container modern-container">
    <nav class="breadcrumb" aria-label="Morzsamenü">
        <a href="{{ route('home') }}">Kezdőlap</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $product->category]) }}">{{ $product->category }}</a>
        <span>/</span>
        <span class="current">{{ $product->name }}</span>
    </nav>

    <div class="detail-grid modern-detail">
        <div class="detail-image">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            @if ($product->stock < 1)
                <span class="badge badge-out">Elfogyott</span>
            @elseif ($product->stock <= 3)
                <span class="badge badge-low">Utolsó darabok</span>
            @endif
        </div>

        <div class="detail-info">
            <div class="detail-meta">
                <span class="eyebrow">{{ $product->category }}</span>
                @if ($product->sku)
                    <span class="sku-badge">Cikkszám: {{ $product->sku }}</span>
                @endif
            </div>

            <h1>{{ $product->name }}</h1>

            <div class="detail-price-box">
                <strong class="detail-price">{{ money($product->price) }}</strong>
                <span class="stock-pill {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">
                    {{ $product->stock > 0 ? 'Készleten: ' . $product->stock . ' db' : 'Jelenleg nem elérhető' }}
                </span>
            </div>

            @if ($product->description)
                <div class="detail-description">
                    {!! nl2br(e($product->description)) !!}
                </div>
            @endif

            @if ($product->stock > 0)
                <form class="add-form modern-add-form" method="post" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="qty-control">
                        <label for="quantity">Mennyiség</label>
                        <input id="quantity" type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1">
                    </div>
                    <button type="submit" class="btn btn-primary btn-add-large">Kosárba teszem</button>
                </form>
            @else
                <div class="out-of-stock-notice">
                    Ez az alkatrész jelenleg nincs készleten. Nézz körül a hasonló termékek között alább!
                </div>
            @endif

            <div class="detail-perks">
                <div class="perk"><span>🚚</span> Gyors kiszállítás raktárról</div>
                <div class="perk"><span>💳</span> Fizetés utánvéttel átvételkor</div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="related">
            <div class="section-head">
                <div>
                    <p class="eyebrow">AJÁNLÓ</p>
                    <h2>Hasonló termékek</h2>
                </div>
            </div>
            <div class="product-grid modern-grid">
                @foreach ($related as $rel)
                    @include('shop._card', ['product' => $rel])
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection