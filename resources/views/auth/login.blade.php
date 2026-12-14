@extends('layouts.app')
@section('title', 'Belépés')
@section('content')
<main class="auth-wrap modern-auth-wrap">
    <form class="auth-card modern-auth-card" method="post" action="{{ route('login') }}">
        @csrf
        <div class="auth-header">
            <p class="eyebrow">JÓ ÚJRA LÁTNI</p>
            <h1>Bejelentkezés</h1>
            <p class="auth-subtitle">Lépj be a fiókodba a rendeléseid követéséhez és a gyorsabb vásárláshoz.</p>
        </div>

        <div class="auth-fields">
            <label for="login-email">
                E-mail cím
                <input id="login-email" type="email" name="email" autocomplete="email" required value="{{ old('email') }}" placeholder="pelda@email.hu">
            </label>

            <label for="login-password">
                Jelszó
                <input id="login-password" type="password" name="password" autocomplete="current-password" required placeholder="••••••••">
            </label>
        </div>

        <button type="submit" class="btn btn-primary full btn-auth-submit">Belépés</button>

        <p class="auth-foot">
            Még nincs fiókod? <a href="{{ route('register') }}">Regisztrálj</a>
        </p>
    </form>
</main>
@endsection