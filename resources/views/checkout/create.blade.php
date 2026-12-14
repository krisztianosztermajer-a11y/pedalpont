@extends('layouts.app')
@section('title', 'Pénztár')
@section('content')
<main class="container narrow modern-container">
    <p class="eyebrow">MÁR CSAK EGY LÉPÉS</p>
    <h1 class="page-title">Pénztár</h1>

    <div class="checkout-grid modern-checkout-grid">
        <form class="panel part-form modern-checkout-form" method="post" action="{{ route('checkout.store') }}">
            @csrf

            <div class="checkout-section">
                <h2>Szállítási adatok</h2>
                <label>
                    Név
                    <input type="text" name="name" required value="{{ old('name', auth()->user()->name) }}">
                </label>
                <div class="two-fields">
                    <label>
                        E-mail
                        <input type="email" name="email" required value="{{ old('email', auth()->user()->email) }}">
                    </label>
                    <label>
                        Telefonszám
                        <input type="tel" name="phone" required value="{{ old('phone', auth()->user()->phone) }}">
                    </label>
                </div>
                <div class="two-fields">
                    <label>
                        Irányítószám
                        <input type="text" name="postal_code" required value="{{ old('postal_code') }}">
                    </label>
                    <label>
                        Település
                        <input type="text" name="city" required value="{{ old('city') }}">
                    </label>
                </div>
                <label>
                    Utca, házszám
                    <input type="text" name="address" required value="{{ old('address') }}">
                </label>
                <label>
                    Megjegyzés
                    <textarea name="note" rows="3" placeholder="Kapucsengő, átvételi kérés...">{{ old('note') }}</textarea>
                </label>
            </div>

            <div class="checkout-section">
                <h2>Fizetési mód</h2>
                <div class="payment-options">
                    @foreach (\App\Models\Order::PAYMENTS as $value => $label)
                        <label class="radio-label payment-option">
                            <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'cod') === $value)>
                            <span class="payment-text">
                                <strong>{{ $label }}</strong>
                                <small>{{ $value === 'cod' ? 'Fizetés átvételkor' : 'Egyeztetés után' }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary full btn-checkout-submit">Rendelés leadása</button>
        </form>

        <aside class="panel order-summary modern-order-summary">
            <h2>Rendelés összesítése</h2>
            <div class="summary-items">
                @foreach ($items as $i)
                    <div class="summary-line">
                        <span>{{ $i->product->name }} <b>× {{ $i->quantity }}</b></span>
                        <strong>{{ money($i->line_total) }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="summary-total">
                <span>Fizetendő</span>
                <strong>{{ money($total) }}</strong>
            </div>
            <p class="muted tiny checkout-note">
                A szállítási díj jelenleg nincs felszámítva. Ez a projekt demó pénztári folyamata, online bankkártyás fizetés nincs bekötve.
            </p>
        </aside>
    </div>
</main>
@endsection