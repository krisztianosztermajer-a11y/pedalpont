<article class="product-card">
    <a class="product-image" href="{{ route('products.show', $product) }}">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        <span class="category">{{ $product->category }}</span>
        @if ($product->stock < 1)<span class="badge badge-out">Elfogyott</span>
        @elseif ($product->stock <= 3)<span class="badge badge-low">Utolsó darabok</span>@endif
    </a>
    <div class="product-info">
        @if ($product->sku)<p class="sku">{{ $product->sku }}</p>@endif
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="product-bottom">
            <strong>{{ money($product->price) }}</strong>
            <span class="{{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">{{ $product->stock > 0 ? 'Készleten: '.$product->stock.' db' : 'Nincs készleten' }}</span>
        </div>
        <form class="quick-add" method="post" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button class="btn btn-small" @disabled($product->stock < 1)>Kosárba</button>
        </form>
    </div>
</article>
