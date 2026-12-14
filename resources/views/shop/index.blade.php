@extends('layouts.app')
@section('title', 'Kerékpár alkatrészek')
@section('content')
<section class="hero modern-hero">
    <div class="hero-container">
        <div class="hero-inner">
            <p class="eyebrow">MINDEN, AMI KÉT KERÉKEN GURUL</p>
            <h1>Találd meg a következő<br><em>kedvenc alkatrészed.</em></h1>
            <p class="hero-lead">Kerékpár-alkatrészek egy helyen. Gyors szállítás, utánvétes fizetés.</p>
            <div class="hero-actions">
                <a class="btn btn-lime" href="#termekek">Termékek megtekintése</a>
            </div>
            <div class="hero-stats">
                <div class="stat-box">
                    <strong>{{ $categories->sum('n') }}</strong>
                    <span>termék</span>
                </div>
                <div class="stat-box">
                    <strong>{{ $categories->count() }}</strong>
                    <span>kategória</span>
                </div>
                <div class="stat-box">
                    <strong>Utánvét</strong>
                    <span>fizetés átvételkor</span>
                </div>
            </div>
        </div>
        <div class="hero-wheel" aria-hidden="true">
            <div class="wheel-ring">⚙</div>
        </div>
    </div>
</section>

<main class="container modern-container" id="termekek">
    <div class="section-head">
        <div>
            <p class="eyebrow">KÍNÁLAT</p>
            <h2>Elérhető alkatrészek</h2>
        </div>
        <span class="muted result-count">{{ $products->total() }} találat</span>
    </div>

    <div class="filter-panel">
        <div class="chips" role="navigation" aria-label="Kategóriák">
            <a @class(['chip', 'active' => $category === '']) href="{{ route('home', array_filter(['q' => $search, 'sort' => $sort !== 'new' ? $sort : null])) }}">
                Mind
            </a>
            @foreach ($categories as $c)
                <a @class(['chip', 'active' => $category === $c->category]) href="{{ route('home', array_filter(['category' => $c->category, 'q' => $search, 'sort' => $sort !== 'new' ? $sort : null])) }}">
                    <span>{{ $c->category }}</span>
                    <small>{{ $c->n }}</small>
                </a>
            @endforeach
        </div>

        <form class="filters" method="get" action="{{ route('home') }}">
            <div class="filter-search">
                <input type="search" name="q" placeholder="Keresés név vagy leírás alapján..." value="{{ $search }}" aria-label="Keresés név vagy leírás alapján">
            </div>
            @if ($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <select name="sort" aria-label="Rendezés" onchange="this.form.submit()">
                @foreach ($sorts as $key => $s)
                    <option value="{{ $key }}" @selected($sort === $key)>{{ $s[2] }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit">Keresés</button>
            @if ($search !== '' || $category !== '')
                <a class="text-link clear-filters" href="{{ route('home') }}">Szűrők törlése</a>
            @endif
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="empty modern-empty">
            <div class="empty-icon" aria-hidden="true">🔧</div>
            <h3>Még nincs ilyen alkatrész</h3>
            <p>Próbálj más keresést, vagy nézz vissza később.</p>
            @if ($search !== '' || $category !== '')
                <a class="btn btn-ghost" href="{{ route('home') }}">Összes alkatrész mutatása</a>
            @endif
        </div>
    @else
        <div class="product-grid modern-grid">
            @foreach ($products as $product)
                @include('shop._card')
            @endforeach
        </div>
        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    @endif
</main>

<script>
(function () {
    const storageKey = 'pedalpont_shop_scroll_y';

    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    function saveScrollPosition() {
        sessionStorage.setItem(storageKey, String(window.scrollY));
    }

    document.querySelectorAll('form.filters, form.quick-add').forEach(function (form) {
        form.addEventListener('submit', saveScrollPosition);

        const sortSelect = form.querySelector('select[name="sort"]');
        if (sortSelect) {
            sortSelect.addEventListener('change', saveScrollPosition);
        }
    });

    document.querySelectorAll('.filter-panel .chips a').forEach(function (link) {
        link.addEventListener('click', saveScrollPosition);
    });

    window.addEventListener('load', function () {
        const savedY = sessionStorage.getItem(storageKey);
        if (savedY !== null) {
            sessionStorage.removeItem(storageKey);
            const targetY = parseInt(savedY, 10);
            setTimeout(function () {
                window.scrollTo({ top: targetY, behavior: 'instant' });
            }, 0);
        }
    });
})();
</script>
@endsection