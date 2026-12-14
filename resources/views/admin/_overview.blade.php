<div class="stats-grid">
    <div class="stat-card"><span>Aktív termékek</span><strong>{{ $stats['products'] }}</strong><small>{{ $stats['lowStock'] }} alacsony készletű (≤ 3 db)</small></div>
    <div class="stat-card"><span>Rendelések</span><strong>{{ $stats['orders'] }}</strong><small>összesen</small></div>
    <div class="stat-card"><span>Új rendelések</span><strong>{{ $stats['new'] }}</strong><small>feldolgozásra vár</small></div>
    <div class="stat-card"><span>Bevétel</span><strong>{{ money($stats['revenue']) }}</strong><small>lemondottak nélkül</small></div>
</div>
<section class="panel">
    <h2>Legutóbbi rendelések</h2>
    @if ($recent->isEmpty())
        <p class="muted">Még nem érkezett rendelés.</p>
    @else
        <div class="table-wrap"><table>
            <thead><tr><th>Rendelés</th><th>Vásárló</th><th>Összeg</th><th>Állapot</th></tr></thead>
            <tbody>
            @foreach ($recent as $o)
                <tr><td>#{{ $o->order_number }}</td><td>{{ $o->customer_name }}</td><td>{{ money($o->total) }}</td><td><span class="status status-{{ $o->status }}">{{ $o->status_label }}</span></td></tr>
            @endforeach
            </tbody>
        </table></div>
        <a class="text-link center" href="{{ route('admin', ['tab' => 'orders']) }}">Összes rendelés →</a>
    @endif
</section>
