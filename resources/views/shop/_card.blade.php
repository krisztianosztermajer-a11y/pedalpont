<article class="product-card modern-product-card {{ $product->stock < 1 ? 'is-out-of-stock' : '' }}">
    <a class="product-image" href="{{ route('products.show', $product) }}">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        <span class="category">{{ $product->category }}</span>
        @if ($product->stock < 1)
            <span class="badge badge-out">Elfogyott</span>
        @elseif ($product->stock <= 3)
            <span class="badge badge-low">Utolsó darabok</span>
        @endif
    </a>

    <div class="product-info">
        <div class="product-meta-top">
            @if ($product->sku)
                <p class="sku">{{ $product->sku }}</p>
            @endif
            <span class="stock-pill {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">
                {{ $product->stock > 0 ? 'Készleten: ' . $product->stock . ' db' : 'Nincs készleten' }}
            </span>
        </div>

        <h3 class="product-title">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>

        <div class="product-bottom">
            <strong class="product-price">{{ money($product->price) }}</strong>

            <form class="quick-add" method="post" action="{{ route('cart.add') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn btn-small btn-cart" @disabled($product->stock < 1)>
                    {{ $product->stock < 1 ? 'Elfogyott' : 'Kosárba' }}
                </button>
            </form>
        </div>
    </div>
</article>