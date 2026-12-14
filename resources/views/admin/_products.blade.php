<div class="admin-columns modern-admin-columns">
    <section class="panel modern-panel">
        <div class="panel-head-row">
            <h2>{{ $edit ? 'Termék szerkesztése' : 'Új termék feltöltése' }}</h2>
            @if ($edit)
                <a class="text-link" href="{{ route('admin', ['tab' => 'products']) }}">Mégse</a>
            @endif
        </div>

        <form class="part-form modern-part-form" method="post" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.products.update', $edit) : route('admin.products.store') }}">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <label for="prod-name">
                Termék neve
                <input id="prod-name" type="text" name="name" required maxlength="150"
                       value="{{ old('name', $edit->name ?? '') }}" placeholder="Pl. Shimano féktárcsa">
            </label>

            <label for="prod-category">
                Kategória
                <input id="prod-category" type="text" name="category" required maxlength="100"
                       value="{{ old('category', $edit->category ?? '') }}" placeholder="Pl. Fékek">
            </label>

            <label for="prod-sku">
                Cikkszám <small>(nem kötelező)</small>
                <input id="prod-sku" type="text" name="sku" maxlength="60"
                       value="{{ old('sku', $edit->sku ?? '') }}" placeholder="Pl. RT-MT800-160">
            </label>

            <div class="two-fields">
                <label for="prod-price">
                    Ár (Ft)
                    <input id="prod-price" type="number" name="price" min="0" required
                           value="{{ old('price', $edit->price ?? 0) }}">
                </label>
                <label for="prod-stock">
                    Készlet (db)
                    <input id="prod-stock" type="number" name="stock" min="0" required
                           value="{{ old('stock', $edit->stock ?? 0) }}">
                </label>
            </div>

            <label for="prod-description">
                Leírás
                <textarea id="prod-description" name="description" rows="4"
                          placeholder="Rövid termékleírás...">{{ old('description', $edit->description ?? '') }}</textarea>
            </label>

            <div class="file-upload-box">
                <label for="prod-image" class="file-upload-label">
                    <span>Termékkép</span>
                    <input id="prod-image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                    <small>JPG, PNG, WEBP vagy GIF, legfeljebb 4 MB. Nem kötelező.</small>
                </label>
                @if ($edit?->image)
                    <p class="muted current-file-note">Jelenlegi kép: <strong>{{ $edit->image }}</strong></p>
                @endif
            </div>

            @if ($edit)
                <label class="check-label modern-check-label" for="prod-active">
                    <input id="prod-active" type="checkbox" name="active" value="1"
                           @checked(old('active', $edit->active))>
                    <span>Látható a webshopban</span>
                </label>
            @endif

            <button class="btn btn-primary full btn-submit-spaced" type="submit">
                {{ $edit ? 'Módosítások mentése' : 'Termék feltöltése' }}
            </button>

            @if ($edit)
                <a class="text-link center" href="{{ route('admin', ['tab' => 'products']) }}">Szerkesztés megszakítása</a>
            @endif
        </form>
    </section>

    <section class="panel modern-panel">
        <div class="panel-head-row">
            <h2>Feltöltött termékek</h2>
            <span class="result-count">{{ $products->count() }} db</span>
        </div>

        @if ($products->isEmpty())
            <p class="muted">Még nem töltöttél fel terméket.</p>
        @else
            <div class="table-wrap modern-table-wrap">
                <table class="modern-table admin-products-table">
                    <thead>
                        <tr>
                            <th>Termék</th>
                            <th>Ár</th>
                            <th>Készlet</th>
                            <th>Művelet</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($products as $p)
                        <tr @class(['inactive-row' => ! $p->active])>
                            <td>
                                <strong class="product-row-title">{{ $p->name }}</strong>
                                <small>
                                    {{ $p->category }}{{ $p->sku ? ' · ' . $p->sku : '' }}
                                    @unless ($p->active)
                                        · <span class="inactive-badge">inaktív</span>
                                    @endunless
                                </small>
                            </td>
                            <td class="order-cell-total"><strong>{{ money($p->price) }}</strong></td>
                            <td class="stock-cell">
                                <span class="stock-chip {{ $p->stock > 0 ? ($p->stock <= 3 ? 'low' : 'ok') : 'empty-stock' }}">
                                    {{ $p->stock }} db
                                </span>
                            </td>
                            <td class="actions modern-actions">
                                <a class="edit-link" href="{{ route('admin', ['tab' => 'products', 'edit' => $p->id]) }}">Szerkesztés</a>
                                @if ($p->active)
                                    <form method="post" action="{{ route('admin.products.destroy', $p) }}"
                                          onsubmit="return confirm('Biztosan inaktiválod ezt a terméket?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="delete-btn" type="submit">Inaktiválás</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>