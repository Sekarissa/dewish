@extends('layouts.app')

@section('title', 'Search — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="global-search-page">
        <section class="global-search-heading">
            <span class="eyebrow">FIND YOUR BEAUTY FAVOURITES</span>
            <h1>Let's find something lovely.</h1>

            <form action="{{ route('global.search') }}" method="GET" class="search-page-form">
                <input type="search" name="search" value="{{ $search }}"
                    placeholder="Search products, brands, ingredients..." required>
                <button type="submit">Search</button>
            </form>

            @if ($search !== '')
                <p>Search results for <strong>"{{ $search }}"</strong></p>
            @endif
        </section>

        @if ($search !== '')


            {{-- PRODUCTS --}}
            <section class="global-result-section">
                <div class="global-result-title">
                    <h2>Products</h2>
                    <span>{{ $products->count() }} results</span>
                </div>

                @if ($products->isNotEmpty())
                    <div class="product-grid global-product-grid">
                        @foreach ($products as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    <p class="global-empty">No products found.</p>
                @endif
            </section>


            {{-- BRANDS --}}
            <section class="global-result-section">
                <div class="global-result-title">
                    <h2>Brands</h2>
                    <span>{{ $brands->count() }} results</span>
                </div>

                @if ($brands->isNotEmpty())
                    <div class="global-simple-grid">
                        @foreach ($brands as $brand)
                            <a href="{{ $brand->store_slug ? route('store.show', $brand->store_slug) : route('brands') }}"
                                class="global-simple-card">

                                @php
                                    $brandAvatar = $brand->seller_avatar ?: $brand->logo;
                                @endphp

                                @if ($brandAvatar)
                                    <img src="{{ asset('storage/' . ltrim($brandAvatar, '/')) }}" alt="{{ $brand->name }}">
                                @else
                                    <div class="global-simple-placeholder">
                                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div>
                                    <h3>{{ $brand->name }}</h3>
                                    <p>{{ $brand->store_name ?? 'Beauty Brand' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="global-empty">No brands found.</p>
                @endif
            </section>

            {{-- INGREDIENTS --}}
            <section class="global-result-section">
                <div class="global-result-title">
                    <h2>Ingredients</h2>
                    <span>{{ $ingredients->count() }} results</span>
                </div>

                @if ($ingredients->isNotEmpty())
                    <div class="global-simple-grid">
                        @foreach ($ingredients as $ingredient)
                            <a href="{{ route('ingredients.index') }}" class="global-simple-card">

                                @if ($ingredient->image)
                                    <img src="{{ asset('storage/' . ltrim($ingredient->image, '/')) }}"
                                        alt="{{ $ingredient->name }}">
                                @else
                                    <div class="global-simple-placeholder">✿</div>
                                @endif

                                <div>
                                    <h3>{{ $ingredient->name }}</h3>
                                    <p>{{ $ingredient->benefits }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="global-empty">No ingredients found.</p>
                @endif
            </section>

            {{-- NO RESULTS --}}
            @if ($products->isEmpty() && $brands->isEmpty() && $ingredients->isEmpty())
                <div class="global-no-results">
                    <h2>Nothing found just yet.</h2>
                    <p>Try another keyword to discover your beauty favourites.</p>
                </div>
            @endif

        @endif
    </main>

    @include('partials.footer')
@endsection
