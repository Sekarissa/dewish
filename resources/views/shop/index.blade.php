@extends('layouts.app')

@section('title', 'Shop All — DEWISH')

@section('content')
    @include('partials.navbar')

    <section class="editorial-hero shop-hero">
        <div class="editorial-copy">
            <span class="eyebrow">THE DEWISH BEAUTY EDIT · 001</span>
            <h1>Your next<br><em>beauty obsession.</em></h1>
            <p>From everyday essentials to little luxuries. Find the beauty pieces that feel like you.</p>
            <a href="#shopProducts" class="editorial-link">EXPLORE THE COLLECTION ↗</a>
        </div>

        <div class="editorial-visual">
            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=1000" alt="Beauty products">
            <span class="editorial-sticker">GOOD<br>SKIN<br>ENERGY</span>
            <span class="editorial-number">01 / SHOP</span>
        </div>
    </section>

    <main class="inner-page">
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

            <form action="{{ route('shop') }}" method="GET" class="shop-toolbar">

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

                <a href="{{ route('shop') }}">RESET</a>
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
    </main>

    @include('partials.footer')
@endsection
