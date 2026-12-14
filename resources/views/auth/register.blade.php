@extends('layouts.app')
@section('title', 'Regisztráció')
@section('content')
<main class="auth-wrap modern-auth-wrap">
    <form class="auth-card modern-auth-card" method="post" action="{{ route('register') }}">
        @csrf
        <div class="auth-header">
            <p class="eyebrow">CSATLAKOZZ HOZZÁNK</p>
            <h1>Fiók létrehozása</h1>
            <p class="auth-subtitle">Hozz létre fiókot a gyorsabb rendeléshez és a rendelési előzményeid eléréséhez.</p>
        </div>

        <div class="auth-fields">
            <label for="register-name">
                Teljes név
                <input id="register-name" type="text" name="name" autocomplete="name" required value="{{ old('name') }}" placeholder="Kovács Péter">
            </label>

            <label for="register-email">
                E-mail cím
                <input id="register-email" type="email" name="email" autocomplete="email" required value="{{ old('email') }}" placeholder="pelda@email.hu">
            </label>

            <label for="register-phone">
                Telefonszám <small>(nem kötelező)</small>
                <input id="register-phone" type="tel" name="phone" autocomplete="tel" value="{{ old('phone') }}" placeholder="+36 30 123 4567">
            </label>

            <label for="register-password">
                Jelszó <small>(legalább 8 karakter)</small>
                <input id="register-password" type="password" name="password" autocomplete="new-password" minlength="8" required placeholder="••••••••">
            </label>
        </div>

        <button type="submit" class="btn btn-primary full btn-auth-submit">Regisztráció</button>

        <p class="auth-foot">
            Van már fiókod? <a href="{{ route('login') }}">Jelentkezz be</a>
        </p>
    </form>
</main>
@endsection