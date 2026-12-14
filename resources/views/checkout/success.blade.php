@extends('layouts.app')
@section('title', 'Rendelés leadva')
@section('content')
<main class="container narrow modern-container">
    <div class="success-card modern-success-card">
        <div class="success-icon-wrap">
            <div class="success-icon" aria-hidden="true">✓</div>
        </div>
        <p class="eyebrow">KÖSZÖNJÜK A VÁSÁRLÁST</p>
        <h1>Sikeresen leadtad a rendelésed!</h1>
        <p class="success-lead">A rendelésed rögzítettük. Az alábbi azonosítóval bármikor nyomon követheted a folyamatot.</p>

        <div class="order-number-box">
            <span>Rendelés azonosítója</span>
            <strong class="order-number">{{ $number }}</strong>
        </div>

        <div class="success-steps">
            <div class="step-item">
                <b>1. Feldolgozás</b>
                <span>Összekészítjük az alkatrészeket</span>
            </div>
            <div class="step-item">
                <b>2. Szállítás</b>
                <span>Átadjuk a futárszolgálatnak</span>
            </div>
            <div class="step-item">
                <b>3. Átvétel</b>
                <span>Kényelmes fizetés a választott módon</span>
            </div>
        </div>

        <div class="success-actions">
            <a class="btn btn-primary" href="{{ route('account') }}">Rendeléseim megtekintése</a>
            <a class="btn btn-outline" href="{{ route('home') }}">Vissza a főoldalra</a>
        </div>
    </div>
</main>
@endsection