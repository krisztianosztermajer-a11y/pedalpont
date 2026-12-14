<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kezdőlap') – {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modern.css') }}">
</head>
<body class="modern-body">
<header class="topbar modern-topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">{{ mb_substr(config('app.name'), 0, 1) }}</span>
            <span class="brand-text">{{ config('app.name') }}</span>
        </a>

        <button type="button" class="nav-toggle" aria-label="Menü megnyitása" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" data-nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Kezdőlap</a>
            @auth
                <a href="{{ route('account') }}" class="{{ request()->routeIs('account*') ? 'is-active' : '' }}">Fiókom</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin') }}" class="nav-admin {{ request()->routeIs('admin*') ? 'is-active' : '' }}">Admin</a>
                @endif
                <form class="nav-form" method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Kilépés</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'is-active' : '' }}">Belépés</a>
                <a href="{{ route('register') }}" class="nav-cta {{ request()->routeIs('register') ? 'is-active' : '' }}">Regisztráció</a>
            @endauth
            <a class="cart-link {{ request()->routeIs('cart*') ? 'is-active' : '' }}" href="{{ route('cart') }}">
                <span>Kosár</span>
                <b class="cart-badge">{{ \App\Support\Cart::count() }}</b>
            </a>
        </nav>
    </div>
</header>

@if (session('success') || session('error') || $errors->any())
    <div class="flash-wrap" role="status" aria-live="polite">
        @if (session('success'))
            <div class="alert success">
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close" aria-label="Bezárás">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert error">
                <span>{{ session('error') }}</span>
                <button type="button" class="alert-close" aria-label="Bezárás">&times;</button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert error">
                <div class="alert-errors">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
                <button type="button" class="alert-close" aria-label="Bezárás">&times;</button>
            </div>
        @endif
    </div>
@endif

<main class="main-content">
    @yield('content')
</main>

<footer class="modern-footer">
    <div class="footer-inner">
        <div class="foot-brand">
            <strong>{{ config('app.name') }}</strong>
            <p>Alkatrészek és kiegészítők minden bringásnak.</p>
        </div>
        <div class="foot-links">
            <a href="{{ route('home') }}">Termékek</a>
            <a href="{{ route('cart') }}">Kosár</a>
            <a href="{{ route('account') }}">Fiókom</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin') }}">Admin</a>
                @endif
            @endauth
        </div>
        <div class="foot-meta">
            <span>© {{ date('Y') }} {{ config('app.name') }}</span>
        </div>
    </div>
</footer>

<script>
document.querySelectorAll('.flash-wrap .alert').forEach(function (a) {
    const closeBtn = a.querySelector('.alert-close');
    const hide = function () {
        a.classList.add('hide');
        setTimeout(function () { a.remove(); }, 300);
    };
    if (closeBtn) {
        closeBtn.addEventListener('click', hide);
    }
    setTimeout(hide, a.classList.contains('success') ? 4500 : 9000);
});

const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('[data-nav]');
if (toggle && nav) {
    toggle.addEventListener('click', function () {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
}
</script>
</body>
</html>