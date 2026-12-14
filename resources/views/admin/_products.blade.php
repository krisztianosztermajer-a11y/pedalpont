<div class="admin-columns">
    <section class="panel">
        <h2>{{ $edit ? 'Termék szerkesztése' : 'Új termék feltöltése' }}</h2>
        <form class="part-form" method="post" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.products.update', $edit) : route('admin.products.store') }}">
            @csrf
            @if ($edit) @method('PUT') @endif
            <label>Termék neve<input name="name" required maxlength="150" value="{{ old('name', $edit->name ?? '') }}" placeholder="Pl. Shimano féktárcsa"></label>
            <label>Kategória<input name="category" required maxlength="100" value="{{ old('category', $edit->category ?? '') }}" placeholder="Pl. Fékek"></label>
            <label>Cikkszám <small>(nem kötelező)</small><input name="sku" maxlength="60" value="{{ old('sku', $edit->sku ?? '') }}"></label>
            <div class="two-fields">
                <label>Ár (Ft)<input type="number" name="price" min="0" required value="{{ old('price', $edit->price ?? 0) }}"></label>
                <label>Készlet (db)<input type="number" name="stock" min="0" required value="{{ old('stock', $edit->stock ?? 0) }}"></label>
            </div>
            <label>Leírás<textarea name="description" rows="4" placeholder="Rövid termékleírás...">{{ old('description', $edit->description ?? '') }}</textarea></label>
            <label>Termékkép<input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"><small>JPG, PNG, WEBP vagy GIF, legfeljebb 4 MB. Nem kötelező.</small></label>
            @if ($edit?->image)<p class="muted">Jelenlegi kép: {{ $edit->image }}</p>@endif
            @if ($edit)
                <label class="check-label"><input type="checkbox" name="active" value="1" @checked(old('active', $edit->active))> Látható a webshopban</label>
            @endif
            <button class="btn full" type="submit">{{ $edit ? 'Módosítások mentése' : 'Termék feltöltése' }}</button>
            @if ($edit)<a class="text-link center" href="{{ route('admin', ['tab' => 'products']) }}">Szerkesztés megszakítása</a>@endif
        </form>
    </section>

    <section class="panel">
        <h2>Feltöltött termékek ({{ $products->count() }})</h2>
        @if ($products->isEmpty())
            <p class="muted">Még nem töltöttél fel terméket.</p>
        @else
            <div class="table-wrap"><table>
                <thead><tr><th>Termék</th><th>Ár</th><th>Készlet</th><th>Művelet</th></tr></thead>
                <tbody>
                @foreach ($products as $p)
                    <tr @class(['inactive-row' => ! $p->active])>
                        <td><strong>{{ $p->name }}</strong><small>{{ $p->category }}{{ $p->sku ? ' · '.$p->sku : '' }}{{ $p->active ? '' : ' · inaktív' }}</small></td>
                        <td>{{ money($p->price) }}</td>
                        <td>{{ $p->stock }} db</td>
                        <td class="actions">
                            <a href="{{ route('admin', ['tab' => 'products', 'edit' => $p->id]) }}">Szerkesztés</a>
                            @if ($p->active)
                                <form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Biztosan inaktiválod ezt a terméket?')">
                                    @csrf @method('DELETE')<button class="delete-btn" type="submit">Inaktiválás</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
    </section>
</div>
