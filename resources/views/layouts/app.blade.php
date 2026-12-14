<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kezdőlap') – {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modern.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">
        <span class="brand-mark">{{ mb_substr(config('app.name'), 0, 1) }}</span><span>{{ config('app.name') }}</span>
    </a>
    <nav>
        <a href="{{ route('home') }}">Kezdőlap</a>
        @auth
            <a href="{{ route('account') }}">Fiókom</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin') }}">Admin</a>
            @endif
            <form class="nav-form" method="post" action="{{ route('logout') }}">@csrf<button type="submit">Kilépés</button></form>
        @else
            <a href="{{ route('login') }}">Belépés</a>
            <a href="{{ route('register') }}">Regisztráció</a>
        @endauth
        <a class="cart-link" href="{{ route('cart') }}">Kosár <b>{{ \App\Support\Cart::count() }}</b></a>
    </nav>
</header>

@if (session('success') || session('error') || $errors->any())
    <div class="flash-wrap">
        @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert error">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="alert error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
    </div>
@endif

@yield('content')

<footer>
    <div class="foot-brand"><strong>{{ config('app.name') }}</strong><p>Alkatrészek és kiegészítők minden bringásnak.</p></div>
    <div class="foot-links">
        <a href="{{ route('home') }}">Termékek</a>
        <a href="{{ route('cart') }}">Kosár</a>
        <a href="{{ route('account') }}">Fiókom</a>
    </div>
    <span>© {{ date('Y') }} {{ config('app.name') }}</span>
</footer>
<script>
document.querySelectorAll('.flash-wrap .alert').forEach(function (a) {
    setTimeout(function () { a.classList.add('hide'); }, a.classList.contains('success') ? 4500 : 9000);
});
</script>
</body>
</html>
