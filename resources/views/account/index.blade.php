@extends('layouts.app')
@section('title', 'Fiókom')
@section('content')
<main class="container narrow modern-container">
    <div class="account-hero-row">
        <div>
            <p class="eyebrow">VÁSÁRLÓI FIÓK</p>
            <h1 class="page-title account-title">Szia, {{ auth()->user()->name }}!</h1>
            <p class="muted account-sub">{{ auth()->user()->email }}</p>
        </div>
        <a class="btn btn-outline btn-small" href="{{ route('home') }}">← Vásárlás folytatása</a>
    </div>

    <div class="section-head account-orders-head">
        <h2>Korábbi rendeléseim</h2>
        <span class="result-count">{{ $orders->count() }} rendelés</span>
    </div>

    @if ($orders->isEmpty())
        <div class="empty modern-empty">
            <div class="empty-icon" aria-hidden="true">📦</div>
            <h3>Még nincs rendelésed</h3>
            <p>Nézz körül a termékek között!</p>
            <a class="btn btn-primary" href="{{ route('home') }}">Termékek megtekintése</a>
        </div>
    @else
        <div class="orders-list">
            @foreach ($orders as $o)
                <details class="order-card modern-order-card">
                    <summary>
                        <div class="order-summary-main">
                            <strong>#{{ $o->order_number }}</strong>
                            <small>{{ $o->created_at->format('Y. m. d. H:i') }}</small>
                        </div>
                        <span class="status status-{{ $o->status }}">{{ $o->status_label }}</span>
                        <div class="order-summary-right">
                            <strong class="order-total">{{ money($o->total) }}</strong>
                            <span class="order-chevron" aria-hidden="true">▾</span>
                        </div>
                    </summary>

                    <div class="order-body modern-order-body">
                        <div class="order-items">
                            @foreach ($o->items as $i)
                                <div class="summary-line">
                                    <span>{{ $i->product_name }} <b>× {{ $i->quantity }}</b></span>
                                    <strong>{{ money($i->line_total) }}</strong>
                                </div>
                            @endforeach
                        </div>

                        <div class="order-meta-box">
                            <div>
                                <span>Szállítási cím</span>
                                <strong>{{ $o->postal_code }} {{ $o->city }}, {{ $o->address }}</strong>
                            </div>
                            <div>
                                <span>Fizetési mód</span>
                                <strong>{{ $o->payment_label }}</strong>
                            </div>
                        </div>
                    </div>
                </details>
            @endforeach
        </div>
    @endif
</main>
@endsection