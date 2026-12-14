@extends('layouts.app')
@section('title', 'Pénztár')
@section('content')
<main class="container narrow">
    <p class="eyebrow">MÁR CSAK EGY LÉPÉS</p>
    <h1 class="page-title">Pénztár</h1>
    <div class="checkout-grid">
        <form class="panel part-form" method="post" action="{{ route('checkout.store') }}">
            @csrf
            <h2>Szállítási adatok</h2>
            <label>Név<input name="name" required value="{{ old('name', auth()->user()->name) }}"></label>
            <label>E-mail<input type="email" name="email" required value="{{ old('email', auth()->user()->email) }}"></label>
            <label>Telefonszám<input name="phone" required value="{{ old('phone', auth()->user()->phone) }}"></label>
            <div class="two-fields">
                <label>Irányítószám<input name="postal_code" required value="{{ old('postal_code') }}"></label>
                <label>Település<input name="city" required value="{{ old('city') }}"></label>
            </div>
            <label>Utca, házszám<input name="address" required value="{{ old('address') }}"></label>
            <label>Megjegyzés<textarea name="note" rows="3">{{ old('note') }}</textarea></label>
            <h2>Fizetési mód</h2>
            @foreach (\App\Models\Order::PAYMENTS as $value => $label)
                <label class="radio-label"><input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'cod') === $value)> {{ $label }}{{ $value === 'cod' ? ' (fizetés átvételkor)' : ' (egyeztetés után)' }}</label>
            @endforeach
            <button class="btn full">Rendelés leadása</button>
        </form>
        <aside class="panel order-summary">
            <h2>Rendelés összesítése</h2>
            @foreach ($items as $i)
                <div class="summary-line"><span>{{ $i->product->name }} × {{ $i->quantity }}</span><strong>{{ money($i->line_total) }}</strong></div>
            @endforeach
            <div class="summary-total"><span>Fizetendő</span><strong>{{ money($total) }}</strong></div>
            <p class="muted tiny">A szállítási díj jelenleg nincs felszámítva. Ez a projekt demó pénztári folyamata, online bankkártyás fizetés nincs bekötve.</p>
        </aside>
    </div>
</main>
@endsection
