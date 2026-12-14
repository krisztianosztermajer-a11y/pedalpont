@extends('layouts.app')
@section('title', 'Kosár')
@section('content')
<main class="container narrow">
    <p class="eyebrow">VÁSÁRLÁS</p>
    <h1 class="page-title">A kosarad</h1>

    @if ($items->isEmpty())
        <div class="empty"><div>🛒</div><h3>A kosarad még üres</h3><p>Válassz néhány hasznos alkatrészt!</p><a class="btn" href="{{ route('home') }}">Termékek megtekintése</a></div>
    @else
        <form method="post" action="{{ route('cart.update') }}">
            @csrf @method('PATCH')
            <div class="cart-table">
                @foreach ($items as $item)
                    <div class="cart-row">
                        <img src="{{ $item->product->image_url }}" alt="">
                        <div class="cart-product"><strong>{{ $item->product->name }}</strong><small>{{ money($item->product->price) }} / db</small></div>
                        <input class="qty-input" type="number" name="qty[{{ $item->product->id }}]" min="0" max="{{ $item->product->stock }}" value="{{ $item->quantity }}">
                        <strong>{{ money($item->line_total) }}</strong>
                        <button class="icon-button" type="submit" form="remove-{{ $item->product->id }}" title="Eltávolítás">×</button>
                    </div>
                @endforeach
            </div>
            <div class="cart-actions">
                <button class="btn btn-outline">Kosár frissítése</button>
                <div class="cart-total">
                    <span>Végösszeg</span><strong>{{ money($total) }}</strong>
                    <a class="btn" href="{{ route('checkout') }}">Tovább a pénztárhoz →</a>
                </div>
            </div>
        </form>
        @foreach ($items as $item)
            <form id="remove-{{ $item->product->id }}" method="post" action="{{ route('cart.remove', $item->product->id) }}" class="hidden">@csrf @method('DELETE')</form>
        @endforeach
    @endif
</main>
@endsection
