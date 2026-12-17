@php
    $brandName = $product->brand?->name ?? 'Beauty';
    $categoryName = $product->category?->name ?? '';
    $storeName = $product->store?->name ?? '';

    $imageUrl = $product->image
        ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
            ? $product->image
            : asset('storage/' . $product->image))
        : asset('images/no-product-image.png');

    $tag = null;

    if ($product->old_price && $product->old_price > $product->price) {
        $tag = 'DEAL';
    } elseif ($product->is_featured) {
        $tag = 'FEATURED';
    }
@endphp

<article class="product-card shop-product" data-product-id="{{ $product->id }}" data-store-id="{{ $product->store_id }}"
    data-category="{{ $categoryName }}" data-name="{{ strtolower($product->name . ' ' . $brandName . ' ' . $storeName) }}"
    data-brand="{{ strtolower($brandName) }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">

    <div class="product-image">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}">

        @if ($tag)
            <span class="product-tag">{{ $tag }}</span>
        @endif

        <button type="button" class="wishlist-btn" data-product-id="{{ $product->id }}"
            data-name="{{ $product->name }}" data-brand="{{ $brandName }}" data-price="{{ $product->price }}"
            data-image="{{ $imageUrl }}">
            ♡
        </button>
    </div>

    <div class="product-info">
        <span class="product-brand">{{ $brandName }}</span>

        <h3>
            <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="product-detail-link">
                {{ $product->name }}
            </a>
        </h3>

        <div class="product-price">
            <span>Rp{{ number_format($product->price, 0, ',', '.') }}</span>

            @if ($product->old_price && $product->old_price > $product->price)
                <del>Rp{{ number_format($product->old_price, 0, ',', '.') }}</del>
            @endif
        </div>

        <div class="product-sold-count">
            {{ number_format((int) $product->sold_count) }} sold
        </div>

        <button type="button" class="add-to-cart" data-product-id="{{ $product->id }}" data-variant-id=""
            data-store-id="{{ $product->store_id }}" data-name="{{ $product->name }}"
            data-brand="{{ $brandName }}" data-price="{{ $product->price }}" data-image="{{ $imageUrl }}"
            data-stock="{{ $product->stock }}" @guest
data-login-required="true" @endguest>
            Add to Bag
        </button>

        <button type="button" class="compare-btn" data-product-id="{{ $product->id }}"
            data-name="{{ $product->name }}" data-brand="{{ $brandName }}" data-price="{{ $product->price }}"
            data-image="{{ $imageUrl }}">
            Compare
        </button>

        <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="view-product-link">
            View product details <span>↗</span>
        </a>
    </div>
</article>
