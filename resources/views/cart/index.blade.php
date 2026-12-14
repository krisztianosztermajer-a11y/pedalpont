@extends('layouts.app')
@section('title', 'Kosár')
@section('content')
<main class="container narrow modern-container">
    <p class="eyebrow">VÁSÁRLÁS</p>
    <h1 class="page-title">A kosarad</h1>

    @if ($items->isEmpty())
        <div class="empty modern-empty">
            <div class="empty-icon" aria-hidden="true">🛒</div>
            <h3>A kosarad még üres</h3>
            <p>Válassz néhány hasznos alkatrészt!</p>
            <a class="btn btn-primary" href="{{ route('home') }}">Termékek megtekintése</a>
        </div>
    @else
        <form method="post" action="{{ route('cart.update') }}">
            @csrf
            @method('PATCH')
            <div class="cart-table modern-cart-table">
                @foreach ($items as $item)
                    <div class="cart-row modern-cart-row">
                        <a href="{{ route('products.show', $item->product) }}" class="cart-thumb">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                        </a>
                        <div class="cart-product">
                            <a href="{{ route('products.show', $item->product) }}" class="cart-item-title">
                                <strong>{{ $item->product->name }}</strong>
                            </a>
                            <small>{{ money($item->product->price) }} / db</small>
                        </div>
                        <div class="cart-qty-wrap">
                            <input class="qty-input" type="number" name="qty[{{ $item->product->id }}]" min="0" max="{{ $item->product->stock }}" value="{{ $item->quantity }}" aria-label="{{ $item->product->name }} mennyisége">
                        </div>
                        <strong class="cart-line-total">{{ money($item->line_total) }}</strong>
                        <button class="icon-button" type="submit" form="remove-{{ $item->product->id }}" title="Eltávolítás" aria-label="{{ $item->product->name }} eltávolítása">&times;</button>
                    </div>
                @endforeach
            </div>

            <div class="cart-actions modern-cart-actions">
                <div class="cart-left-actions">
                    <button type="submit" class="btn btn-outline">Kosár frissítése</button>
                    <a class="text-link" href="{{ route('home') }}">← Vásárlás folytatása</a>
                </div>
                <div class="cart-summary-card">
                    <div class="cart-summary-row">
                        <span>Fizetendő végösszeg</span>
                        <strong class="cart-grand-total">{{ money($total) }}</strong>
                    </div>
                    <p class="tiny muted">Utánvétes fizetés vagy online/átvételi rendezés a pénztárban.</p>
                    <a class="btn btn-primary full" href="{{ route('checkout') }}">Tovább a pénztárhoz →</a>
                </div>
            </div>
        </form>

        @foreach ($items as $item)
            <form id="remove-{{ $item->product->id }}" method="post" action="{{ route('cart.remove', $item->product->id) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
</main>
@endsection