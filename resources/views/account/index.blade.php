@extends('layouts.app')
@section('title', 'Fiókom')
@section('content')
<main class="container narrow">
    <p class="eyebrow">VÁSÁRLÓI FIÓK</p>
    <h1 class="page-title">Szia, {{ auth()->user()->name }}!</h1>
    <div class="section-head"><h2>Korábbi rendeléseim</h2><span class="muted">{{ $orders->count() }} rendelés</span></div>

    @if ($orders->isEmpty())
        <div class="empty"><div>📦</div><h3>Még nincs rendelésed</h3><p>Nézz körül a termékek között!</p><a class="btn" href="{{ route('home') }}">Termékek megtekintése</a></div>
    @else
        @foreach ($orders as $o)
            <details class="order-card">
                <summary>
                    <div><strong>#{{ $o->order_number }}</strong><small>{{ $o->created_at->format('Y.m.d. H:i') }}</small></div>
                    <span class="status status-{{ $o->status }}">{{ $o->status_label }}</span>
                    <strong class="order-total">{{ money($o->total) }}</strong>
                </summary>
                <div class="order-body">
                    @foreach ($o->items as $i)
                        <div class="summary-line"><span>{{ $i->product_name }} × {{ $i->quantity }}</span><strong>{{ money($i->line_total) }}</strong></div>
                    @endforeach
                    <p class="muted tiny">Szállítási cím: {{ $o->postal_code }} {{ $o->city }}, {{ $o->address }}<br>Fizetés: {{ $o->payment_label }}</p>
                </div>
            </details>
        @endforeach
    @endif
</main>
@endsection
