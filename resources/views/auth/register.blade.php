@extends('layouts.app')
@section('title', 'Regisztráció')
@section('content')
<main class="auth-wrap">
    <form class="auth-card" method="post" action="{{ route('register') }}">
        @csrf
        <p class="eyebrow">CSATLAKOZZ HOZZÁNK</p>
        <h1>Fiók létrehozása</h1>
        <label>Teljes név<input name="name" required value="{{ old('name') }}"></label>
        <label>E-mail cím<input type="email" name="email" required value="{{ old('email') }}"></label>
        <label>Telefonszám <small>(nem kötelező)</small><input name="phone" value="{{ old('phone') }}"></label>
        <label>Jelszó <small>(legalább 8 karakter)</small><input type="password" name="password" minlength="8" required></label>
        <button class="btn full">Regisztráció</button>
        <p class="auth-foot">Van már fiókod? <a href="{{ route('login') }}">Jelentkezz be</a></p>
    </form>
</main>
@endsection
