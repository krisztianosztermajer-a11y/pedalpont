@extends('layouts.app')
@section('title', 'Belépés')
@section('content')
<main class="auth-wrap">
    <form class="auth-card" method="post" action="{{ route('login') }}">
        @csrf
        <p class="eyebrow">JÓ ÚJRA LÁTNI</p>
        <h1>Bejelentkezés</h1>
        <label>E-mail cím<input type="email" name="email" required value="{{ old('email') }}"></label>
        <label>Jelszó<input type="password" name="password" required></label>
        <button class="btn full">Belépés</button>
        <p class="auth-foot">Még nincs fiókod? <a href="{{ route('register') }}">Regisztrálj</a></p>
    </form>
</main>
@endsection
