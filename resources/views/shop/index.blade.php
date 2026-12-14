@extends('layouts.app')
@section('title', 'Kerékpár alkatrészek')
@section('content')
<section class="hero">
    <div class="hero-inner">
        <p class="eyebrow">MINDEN, AMI KÉT KERÉKEN GURUL</p>
        <h1>Találd meg a következő<br><em>kedvenc alkatrészed.</em></h1>
        <p>Kerékpár-alkatrészek egy helyen. Gyors szállítás, utánvétes fizetés.</p>
        <a class="btn btn-lime" href="#termekek">Termékek megtekintése</a>
        <div class="hero-stats">
            <div><strong>{{ $categories->sum('n') }}</strong><span>termék</span></div>
            <div><strong>{{ $categories->count() }}</strong><span>kategória</span></div>
            <div><strong>Utánvét</strong><span>fizetés átvételkor</span></div>
        </div>
    </div>
    <div class="hero-wheel">⚙</div>
</section>

<main class="container" id="termekek">
    <div class="section-head">
        <div><p class="eyebrow">KÍNÁLAT</p><h2>Elérhető alkatrészek</h2></div>
        <span class="muted">{{ $products->total() }} találat</span>
    </div>

    <div class="chips">
        <a @class(['chip', 'active' => $category === '']) href="{{ route('home', array_filter(['q' => $search, 'sort' => $sort !== 'new' ? $sort : null])) }}">Mind</a>
        @foreach ($categories as $c)
            <a @class(['chip', 'active' => $category === $c->category]) href="{{ route('home', array_filter(['category' => $c->category, 'q' => $search, 'sort' => $sort !== 'new' ? $sort : null])) }}">{{ $c->category }} <small>{{ $c->n }}</small></a>
        @endforeach
    </div>

    <form class="filters" method="get" action="{{ route('home') }}">
        <input type="search" name="q" placeholder="Keresés név vagy leírás alapján..." value="{{ $search }}">
        @if ($category !== '')<input type="hidden" name="category" value="{{ $category }}">@endif
        <select name="sort" onchange="this.form.submit()">
            @foreach ($sorts as $key => $s)<option value="{{ $key }}" @selected($sort === $key)>{{ $s[2] }}</option>@endforeach
        </select>
        <button class="btn" type="submit">Keresés</button>
        @if ($search !== '' || $category !== '')<a class="text-link" href="{{ route('home') }}">Szűrők törlése</a>@endif
    </form>

    @if ($products->isEmpty())
        <div class="empty"><div>🔧</div><h3>Még nincs ilyen alkatrész</h3><p>Próbálj más keresést, vagy nézz vissza később.</p></div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                @include('shop._card')
            @endforeach
        </div>
        {{ $products->links() }}
    @endif
</main>
@endsection
