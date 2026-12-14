<section class="panel">
    <h2>Rendelések ({{ $orders->count() }})</h2>
    @if ($orders->isEmpty())
        <p class="muted">Még nem érkezett rendelés.</p>
    @else
        <div class="table-wrap"><table>
            <thead><tr><th>Rendelés</th><th>Vásárló</th><th>Tételek</th><th>Összeg</th><th>Fizetés</th><th>Állapot</th></tr></thead>
            <tbody>
            @foreach ($orders as $o)
                <tr>
                    <td><strong>#{{ $o->order_number }}</strong><small>{{ $o->created_at->format('Y.m.d. H:i') }}</small></td>
                    <td>{{ $o->customer_name }}<small>{{ $o->email }} · {{ $o->phone }}</small><small>{{ $o->postal_code }} {{ $o->city }}, {{ $o->address }}</small>@if ($o->note)<small>Megjegyzés: {{ $o->note }}</small>@endif</td>
                    <td>@foreach ($o->items as $i){{ $i->product_name }} × {{ $i->quantity }}<br>@endforeach</td>
                    <td>{{ money($o->total) }}</td>
                    <td>{{ $o->payment_label }}</td>
                    <td>
                        <form class="status-form" method="post" action="{{ route('admin.orders.status', $o) }}">
                            @csrf @method('PATCH')
                            <select name="status">
                                @foreach (\App\Models\Order::STATUSES as $value => $label)
                                    <option value="{{ $value }}" @selected($o->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-small">Mentés</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</section>
