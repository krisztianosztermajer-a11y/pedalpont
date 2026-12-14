<div class="stats-grid modern-stats-grid">
    <div class="stat-card modern-stat-card {{ $stats['lowStock'] > 0 ? 'has-warning' : '' }}">
        <span class="stat-label">Aktív termékek</span>
        <strong>{{ $stats['products'] }}</strong>
        <small>{{ $stats['lowStock'] }} alacsony készletű (legfeljebb 3 db)</small>
    </div>
    <div class="stat-card modern-stat-card">
        <span class="stat-label">Rendelések</span>
        <strong>{{ $stats['orders'] }}</strong>
        <small>összesen</small>
    </div>
    <div class="stat-card modern-stat-card {{ $stats['new'] > 0 ? 'has-highlight' : '' }}">
        <span class="stat-label">Új rendelések</span>
        <strong>{{ $stats['new'] }}</strong>
        <small>feldolgozásra vár</small>
    </div>
    <div class="stat-card modern-stat-card stat-revenue">
        <span class="stat-label">Bevétel</span>
        <strong>{{ money($stats['revenue']) }}</strong>
        <small>lemondottak nélkül</small>
    </div>
</div>

<section class="panel modern-panel">
    <div class="panel-head-row">
        <h2>Legutóbbi rendelések</h2>
        @if ($recent->isNotEmpty())
            <a class="text-link" href="{{ route('admin', ['tab' => 'orders']) }}">Összes rendelés →</a>
        @endif
    </div>

    @if ($recent->isEmpty())
        <p class="muted">Még nem érkezett rendelés.</p>
    @else
        <div class="table-wrap modern-table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Rendelés</th>
                        <th>Vásárló</th>
                        <th>Összeg</th>
                        <th>Állapot</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($recent as $o)
                    <tr>
                        <td><strong>#{{ $o->order_number }}</strong></td>
                        <td>{{ $o->customer_name }}</td>
                        <td class="order-cell-total"><strong>{{ money($o->total) }}</strong></td>
                        <td><span class="status status-{{ $o->status }}">{{ $o->status_label }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <a class="text-link center overview-footer-link" href="{{ route('admin', ['tab' => 'orders']) }}">Összes rendelés megtekintése →</a>
    @endif
</section>