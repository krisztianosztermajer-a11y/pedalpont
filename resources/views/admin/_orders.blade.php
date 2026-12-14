<section class="panel modern-panel admin-orders-panel">
    <div class="panel-head-row">
        <h2>Rendelések</h2>
        <span class="result-count">{{ $orders->count() }} db</span>
    </div>

    @if ($orders->isEmpty())
        <p class="muted">Még nem érkezett rendelés.</p>
    @else
        <div class="table-wrap modern-table-wrap">
            <table class="modern-table admin-orders-table">
                <thead>
                    <tr>
                        <th>Rendelés</th>
                        <th>Vásárló</th>
                        <th>Tételek</th>
                        <th>Összeg</th>
                        <th>Fizetés</th>
                        <th>Állapot</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($orders as $o)
                    <tr>
                        <td class="order-cell-id">
                            <strong>#{{ $o->order_number }}</strong>
                            <small>{{ $o->created_at->format('Y. m. d. H:i') }}</small>
                        </td>
                        <td class="order-cell-customer">
                            <div class="customer-name">{{ $o->customer_name }}</div>
                            <small>{{ $o->email }} · {{ $o->phone }}</small>
                            <small>{{ $o->postal_code }} {{ $o->city }}, {{ $o->address }}</small>
                            @if ($o->note)
                                <small class="order-note">Megjegyzés: {{ $o->note }}</small>
                            @endif
                        </td>
                        <td class="order-cell-items">
                            <ul class="order-item-list">
                                @foreach ($o->items as $i)
                                    <li><span>{{ $i->product_name }}</span> <b>× {{ $i->quantity }}</b></li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="order-cell-total">
                            <strong>{{ money($o->total) }}</strong>
                        </td>
                        <td>
                            <span class="payment-tag">{{ $o->payment_label }}</span>
                        </td>
                        <td>
                            <div class="status-control-wrap">
                                <span class="status status-{{ $o->status }}">{{ $o->status_label }}</span>
                                <form class="status-form modern-status-form" method="post" action="{{ route('admin.orders.status', $o) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" aria-label="Rendelés #{{ $o->order_number }} állapota">
                                        @foreach (\App\Models\Order::STATUSES as $value => $label)
                                            <option value="{{ $value }}" @selected($o->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-small">Mentés</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>