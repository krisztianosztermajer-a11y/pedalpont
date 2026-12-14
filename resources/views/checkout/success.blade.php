@extends('layouts.app')
@section('title', 'Rendelés leadva')
@section('content')
<main class="container narrow">
    <div class="success-card">
        <div class="success-icon">✓</div>
        <p class="eyebrow">KÖSZÖNJÜK A VÁSÁRLÁST</p>
        <h1>Sikeresen leadtad a rendelésed!</h1>
        <p>A rendelés azonosítója:</p>
        <strong class="order-number">{{ $number }}</strong>
        <p>A rendelés állapotát a vásárlói fiókodban követheted.</p>
        <a class="btn" href="{{ route('account') }}">Rendeléseim megtekintése</a>
    </div>
</main>
@endsection
