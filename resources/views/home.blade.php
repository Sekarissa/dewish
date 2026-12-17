@extends('layouts.app')

@section('title', 'DEWISH — Your Beauty, Your Choice')

@section('content')

    @include('partials.navbar')

    {{-- SEARCH PANEL --}}
    <div class="search-panel" id="searchPanel">
        <form action="{{ url('/') }}" method="GET" class="search-form">
            <span>⌕</span>
            <input type="text" name="search" placeholder="Search products, brands, or stores..."
                value="{{ request('search') }}">
            <button type="button" id="closeSearch">✕</button>
        </form>
    </div>

    <main>

        @php
            $trendingOfficialStores = collect($trendingOfficialStores ?? [])->take(3);
            $featuredOfficialStores = collect($featuredOfficialStores ?? [])->take(5);
        @endphp

        {{-- OFFICIAL STORE HERO --}}
        <section class="hero-slider official-hero-slider" id="heroSlider">

            @forelse ($trendingOfficialStores as $index => $store)
                <article class="hero-slide {{ $index === 0 ? 'active' : '' }}">

                    <div class="hero-slide-image">
                        <img src="{{ $store->banner ? asset('storage/' . $store->banner) : 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=2000&q=90' }}"
                            alt="{{ $store->brand_name ?: $store->name }} Official Store">
                    </div>

                    <div class="hero-slide-shade"></div>

                    <div class="hero-slide-copy">
                        <span class="eyebrow">
                            OFFICIAL STORE SPOTLIGHT · {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <span class="hero-official-tag">
                            ✳ VERIFIED OFFICIAL STORE
                        </span>

                        <h1>
                            {{ $store->brand_name ?: $store->name }}<br>
                            <em>on the rise.</em>
                        </h1>

                        <p>
                            {{ $store->description ?: 'Discover the beauty brand everyone is falling for.' }}
                        </p>

                        <a href="{{ url('/#shopProducts') }}" class="hero-button">
                            EXPLORE BRAND ↗
                        </a>
                    </div>

                    <span class="hero-image-label">
                        THE OFFICIAL EDIT / {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                </article>

            @empty

                <article class="hero-slide active">

                    <div class="hero-slide-image">
                        <img src="https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=2000&q=90"
                            alt="DEWISH beauty collection">
                    </div>

                    <div class="hero-slide-shade"></div>

                    <div class="hero-slide-copy">
                        <span class="eyebrow">THE DEWISH OFFICIAL EDIT</span>

                        <span class="hero-official-tag">
                            ✳ VERIFIED BRANDS ONLY
                        </span>

                        <h1>
                            Good brands.<br>
                            <em>Good energy.</em>
                        </h1>

                        <p>
                            Meet beauty brands worth knowing, all in one lovely place.
                        </p>

                        <a href="{{ url('/#shopProducts') }}" class="hero-button">
                            EXPLORE BEAUTY ↗
                        </a>
                    </div>

                    <span class="hero-image-label">THE OFFICIAL EDIT</span>

                </article>
            @endforelse

            <div class="hero-slider-controls">

                <button type="button" id="heroPrev" aria-label="Previous slide">
                    ←
                </button>

                <div class="hero-dots">

                    @forelse ($trendingOfficialStores as $index => $store)
                        <button type="button" class="hero-dot {{ $index === 0 ? 'active' : '' }}"
                            data-slide="{{ $index }}" aria-label="Slide {{ $index + 1 }}">
                        </button>
                    @empty
                        <button type="button" class="hero-dot active" data-slide="0" aria-label="Slide 1">
                        </button>
                    @endforelse

                </div>

                <button type="button" id="heroNext" aria-label="Next slide">
                    →
                </button>

            </div>

        </section>


        {{-- TRENDING NOW --}}
        <section class="product-section section-padding" id="trending">

            <div class="section-heading">
                <div>
                    <span class="section-kicker">CURRENTLY OBSESSED</span>
                    <h2>Trending <em>now.</em></h2>
                </div>

                <a href="{{ url('/#shopProducts') }}" class="text-link">
                    See all products ↗
                </a>
            </div>

            <div class="product-grid">

                @forelse ($trending as $index => $product)
                    @php
                        $productImage = $product->image
                            ? asset('storage/' . $product->image)
                            : 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=85';

                        $productBrand = $product->brand?->name ?? ($product->store?->name ?? 'DEWISH');
                    @endphp

                    <article class="product-card">

                        <div class="product-image">
                            <img src="{{ $productImage }}" alt="{{ $product->name }}">

                            <span class="product-badge">
                                {{ $index === 0 ? 'TRENDING #1' : 'TRENDING' }}
                            </span>

                            <button type="button" class="wishlist-btn" aria-label="Add to wishlist"
                                data-product-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                data-brand="{{ $productBrand }}" data-price="{{ (int) $product->price }}"
                                data-image="{{ $productImage }}">
                                ♡
                            </button>

                            <button type="button" class="quick-add add-to-cart" data-name="{{ $product->name }}"
                                data-brand="{{ $productBrand }}" data-price="{{ (int) $product->price }}"
                                data-image="{{ $productImage }}" @guest data-login-required="true" @endguest>
                                ADD TO BAG +
                            </button>
                        </div>

                        <div class="product-info">

                            <span class="product-brand">
                                {{ $productBrand }}
                            </span>

                            <h3>
                                <a href="{{ route('product.show', ['slug' => $product->slug]) }}"
                                    class="product-detail-link">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="product-price">
                                <strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong>

                                @if ($product->old_price)
                                    <del>Rp {{ number_format((float) $product->old_price, 0, ',', '.') }}</del>
                                @endif
                            </div>

                            <div class="product-rating">
                                ★ {{ number_format((float) ($product->reviews_avg_rating ?? 0), 1) }}
                                <span>({{ $product->reviews_count }} reviews ·
                                    {{ number_format((int) $product->period_sold) }} sold / 30 days)</span>
                            </div>

                        </div>

                    </article>
                @empty
                    <p class="product-empty-state">New beauty favorites are on their way.</p>
                @endforelse

            </div>

        </section>

        {{-- BEAUTY BESTIES --}}
        <section class="product-section best-seller-section section-padding" id="best-sellers">

            <div class="section-heading">
                <div>
                    <span class="section-kicker">THE CROWD FAVORITES</span>
                    <h2>Beauty besties.</h2>
                </div>

                <a href="{{ url('/#shopProducts') }}" class="text-link">
                    Shop best sellers ↗
                </a>
            </div>

            <div class="product-grid">

                @forelse ($bestSellers as $index => $product)
                    @php
                        $productImage = $product->image
                            ? asset('storage/' . $product->image)
                            : 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=700&q=85';

                        $productBrand = $product->brand?->name ?? ($product->store?->name ?? 'DEWISH');
                    @endphp

                    <article class="product-card">

                        <div class="product-image">

                            <img src="{{ $productImage }}" alt="{{ $product->name }}">

                            <span class="rank-badge">
                                #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            @php
                                $brandName = $product->brand?->name ?? 'Beauty';

                                $imageUrl = $product->image
                                    ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                                        ? $product->image
                                        : asset('storage/' . $product->image))
                                    : asset('images/no-product-image.png');
                            @endphp

                            <button type="button" class="wishlist-btn" aria-label="Add to wishlist"
                                data-product-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                data-brand="{{ $brandName }}" data-price="{{ $product->price }}"
                                data-image="{{ $imageUrl }}">
                                ♡
                            </button>

                            <button type="button" class="quick-add add-to-cart" data-name="{{ $product->name }}"
                                data-brand="{{ $productBrand }}" data-price="{{ (int) $product->price }}"
                                data-image="{{ $productImage }}" @guest data-login-required="true" @endguest>
                                ADD TO BAG +
                            </button>

                        </div>

                        <div class="product-info">

                            <span class="product-brand">
                                {{ $productBrand }}
                            </span>

                            <h3>
                                <a href="{{ route('product.show', ['slug' => $product->slug]) }}"
                                    class="product-detail-link">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="product-price">
                                <strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong>
                            </div>

                            <div class="product-rating">
                                ★ {{ number_format((float) ($product->reviews_avg_rating ?? 0), 1) }}
                                <span>({{ $product->reviews_count }} reviews ·
                                    {{ number_format((int) $product->total_sold) }} sold total)</span>
                            </div>

                        </div>

                    </article>
                @empty
                    <p class="product-empty-state">Your future beauty besties will appear here.</p>
                @endforelse

            </div>

        </section>

        {{-- BEAUTY CATEGORIES --}}
        <section class="category-section section-padding" id="categories">

            <div class="section-heading">
                <div>
                    <span class="section-kicker">FIND YOUR BEAUTY MOOD</span>
                    <h2>What's your <em>ritual?</em></h2>
                </div>

                <p class="heading-description">
                    Your routine, your rules. Find your next favorite.
                </p>
            </div>

            <div class="category-grid">

                <a href="{{ url('/?category=Skincare#shopProducts') }}" class="category-card category-skincare">
                    <img src="https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=900" alt="Skincare">

                    <div class="category-overlay">
                        <span>01</span>
                        <h3>Skin<br>care.</h3>
                        <p>For that healthy glow ↗</p>
                    </div>
                </a>

                <a href="{{ url('/?category=Makeup#shopProducts') }}" class="category-card category-makeup">
                    <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=900" alt="Makeup">

                    <div class="category-overlay">
                        <span>02</span>
                        <h3>Make<br>up.</h3>
                        <p>Express yourself ↗</p>
                    </div>
                </a>

                <a href="{{ url('/?category=Bodycare#shopProducts') }}" class="category-card category-bodycare">
                    <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=900" alt="Body Care">

                    <div class="category-overlay">
                        <span>03</span>
                        <h3>Body<br>care.</h3>
                        <p>Love every inch ↗</p>
                    </div>
                </a>

                <a href="{{ url('/?category=Haircare#shopProducts') }}" class="category-card category-haircare">
                    <img src="https://images.unsplash.com/photo-1527799820374-dcf8d9d4a388?w=900" alt="Hair Care">

                    <div class="category-overlay">
                        <span>04</span>
                        <h3>Hair<br>care.</h3>
                        <p>Good hair energy ↗</p>
                    </div>
                </a>

                <a href="{{ url('/?category=Fragrance#shopProducts') }}" class="category-card category-fragrance">
                    <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?w=900" alt="Fragrance">

                    <div class="category-overlay">
                        <span>05</span>
                        <h3>Fra<br>grance.</h3>
                        <p>Leave a little magic ↗</p>
                    </div>
                </a>

                <a href="{{ url('/?category=Beauty Tools#shopProducts') }}" class="category-card category-tools">
                    <img src="https://images.unsplash.com/photo-1631730359585-38a4935cbec4?w=900" alt="Beauty Tools">

                    <div class="category-overlay">
                        <span>06</span>
                        <h3>Beauty<br>tools.</h3>
                        <p>Your beauty essentials ↗</p>
                    </div>
                </a>

            </div>

        </section>

        {{-- SHOP ALL PRODUCTS --}}
        <section class="inner-page">
            <section class="catalog-section" id="shopProducts">

                <div class="catalog-heading">
                    <div>
                        <span class="eyebrow">A LITTLE BIT OF EVERYTHING</span>
                        <h2>Shop all products</h2>
                    </div>

                    <span class="result-count">
                        {{ $products->total() }} PRODUCTS
                    </span>
                </div>

                <form action="{{ url('/') }}" method="GET" class="shop-toolbar">

                    <div class="shop-search">
                        <input type="text" name="search" placeholder="Search products or brands..."
                            value="{{ request('search') }}">

                        <button type="submit">SEARCH ↗</button>
                    </div>

                    <select name="category" id="categoryFilter">
                        <option value="">All categories</option>

                        @foreach (['Skincare', 'Makeup', 'Bodycare', 'Haircare', 'Fragrance', 'Beauty Tools'] as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    <select name="sort" id="sortProducts">
                        <option value="default" @selected(request('sort', 'default') === 'default')>
                            Sort: Recommended
                        </option>

                        <option value="popular" @selected(request('sort') === 'popular')>
                            Most Popular
                        </option>

                        <option value="low" @selected(request('sort') === 'low')>
                            Price: Low to High
                        </option>

                        <option value="high" @selected(request('sort') === 'high')>
                            Price: High to Low
                        </option>

                        <option value="name" @selected(request('sort') === 'name')>
                            Name: A to Z
                        </option>
                    </select>

                    <button type="submit">APPLY FILTER</button>

                    <a href="{{ url('/#shopProducts') }}">RESET</a>

                </form>

                <div class="product-grid shop-product-grid" id="shopProductGrid">

                    @forelse($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @empty
                        <p class="empty-state">
                            No products found. Try another search.
                        </p>
                    @endforelse

                </div>

                <div class="shop-pagination">
                    {{ $products->links() }}
                </div>

            </section>
        </section>

        {{-- A LITTLE TREAT FOR YOU --}}
        <section class="deals-section deals-fullbleed">

            <div class="deals-image">
                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=2200&q=90"
                    alt="Beauty model editorial campaign">
            </div>

            <div class="deals-content">

                <span class="section-kicker">
                    A LITTLE TREAT FOR YOU
                </span>

                <h2>
                    Good skin.<br>
                    Great <em>deals.</em>
                </h2>

                <div class="deals-divider"></div>

                <p>
                    Your favorite beauty finds, now with a little something extra.
                </p>

                <div class="deal-stamp">
                    <span>A LITTLE</span>
                    <strong>♡</strong>
                    <span>EXTRA LOVE</span>
                </div>

                <a href="{{ route('deals') }}" class="button-light">
                    Shop the deals ↗
                </a>

            </div>

            <div class="deals-decoration">
                JUST FOR YOU ✳
            </div>

            <span class="deals-side-note">
                BEAUTY IS YOUR PLAYGROUND
            </span>

        </section>

        {{-- NEWSLETTER --}}
        <section class="newsletter-section">

            <span class="newsletter-star">✳</span>

            <div>
                <span class="section-kicker">
                    A LITTLE BEAUTY IN YOUR INBOX
                </span>

                <h2>
                    Stay in the <em>glow.</em>
                </h2>

                <p>
                    Get beauty updates, new arrivals, and special treats.
                </p>
            </div>

            <form class="newsletter-form">
                <input type="email" placeholder="Your email address">
                <button type="submit">Join us ↗</button>
            </form>

        </section>

    </main>

    @include('partials.footer')

@endsection
