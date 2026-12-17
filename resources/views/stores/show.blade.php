@extends('layouts.app')

@section('title', $store->name . ' — DEWISH')

@section('content')
    @include('partials.navbar')

    @php
        $mostPopularProducts = $storeProducts->sortByDesc('sold')->take(5);

        $storeBrands = $storeProducts->pluck('brand')->filter()->unique()->sort()->values();
    @endphp

    <main class="store-page">

        {{-- STORE PROFILE --}}
        <section class="store-header">
            <div class="store-avatar">
                @if ($store->seller_avatar)
                    <img src="{{ asset('storage/' . $store->seller_avatar) }}" alt="{{ $store->name }}">
                @else
                    {{ strtoupper(substr($store->name, 0, 1)) }}
                @endif
            </div>

            <div class="store-info">
                <span class="store-label">DEWISH SELLER STORE</span>
                <h1>{{ $store->name }}</h1>
                <p>Your beauty favorites, all in one place.</p>

                <div class="store-meta">
                    <span>{{ $storeProducts->count() }} Products</span>
                    <span>{{ $storeBrands->count() }} Brands</span>
                </div>
            </div>

            <div class="store-header-actions">
                @auth
                    @if (auth()->id() !== $store->user_id)
                        <a href="{{ route('chats.start', ['storeSlug' => $store->slug]) }}" class="store-chat-btn">
                            Chat Seller
                        </a>
                    @endif
                @else
                    <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="store-chat-btn">
                        Chat Seller
                    </a>
                @endauth

                <button type="button" class="store-follow-btn" id="followStoreBtn">
                    ♡ Follow
                </button>
            </div>
        </section>

        {{-- MOST POPULAR --}}
        <section class="store-section most-popular">
            <div class="store-section-heading">
                <div>
                    <span class="store-label">CUSTOMER FAVORITES</span>
                    <h2>Most <em>Popular.</em></h2>
                    <p>The most loved products from this store.</p>
                </div>

                <span class="store-count">TOP 5</span>
            </div>

            <div class="product-grid">
                @forelse ($mostPopularProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p>No popular products available yet.</p>
                @endforelse
            </div>
        </section>

        {{-- SHOP BY BRAND --}}
        <section class="store-section store-brands">
            <div class="store-section-heading">
                <div>
                    <span class="store-label">EXPLORE THE LABELS</span>
                    <h2>Shop by <em>Brand.</em></h2>
                    <p>Discover brands available in this store.</p>
                </div>
            </div>

            <div class="store-brand-list">
                @foreach ($storeBrands as $brand)
                    <button type="button" class="store-brand-item" data-brand="{{ strtolower($brand) }}">
                        {{ $brand }}
                        <span>↗</span>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- ALL PRODUCTS --}}
        <section class="store-catalog" id="store-products">

            <div class="store-heading">
                <div>
                    <span class="store-label">EXPLORE THE COLLECTION</span>
                    <h2>Shop <em>this store.</em></h2>
                </div>

                <span class="store-count">
                    {{ $storeProducts->count() }} PRODUCTS
                </span>
            </div>

            <div class="store-toolbar">
                <div class="store-search">
                    <span>⌕</span>
                    <input type="search" id="storeSearch" placeholder="Search products in this store..."
                        autocomplete="off">
                </div>

                <select id="storeSort" aria-label="Sort products">
                    <option value="default">Recommended</option>
                    <option value="low">Price: Low to High</option>
                    <option value="high">Price: High to Low</option>
                    <option value="popular">Most Popular</option>
                    <option value="name">Name: A to Z</option>
                </select>
            </div>

            <div class="product-grid store-product-grid" id="storeProductGrid">
                @forelse ($storeProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p>This store hasn't added any products yet.</p>
                @endforelse
            </div>

            <div class="store-empty" id="storeEmpty" style="display: none;">
                <span>♡</span>
                <h3>No products found</h3>
                <p>Try another product name.</p>
            </div>

        </section>

    </main>

    @include('partials.footer')
@endsection
