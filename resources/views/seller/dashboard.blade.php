@extends('layouts.app')

@section('title', 'Seller Studio — DEWISH')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-payment.css') }}">
@endpush

@section('content')


    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <main class="seller-dashboard-content">

            {{-- WELCOME --}}
            <section class="seller-welcome" id="store-overview">
                <div class="seller-welcome-copy">
                    <span class="seller-welcome-eyebrow">
                        YOUR LITTLE BUSINESS SPACE
                    </span>

                    <h1>Make your store<br>
                        <em>something lovely.</em>
                    </h1>

                    <p>
                        Welcome back, {{ $profile->full_name ?: auth()->user()->name }}.
                        Here's what's happening with your store today.
                    </p>
                </div>

                <div class="seller-welcome-art">
                    <span class="seller-art-sparkle">✳</span>
                    <span class="seller-art-flower">✿</span>
                    <div class="seller-art-circle">
                        <span>YOUR</span>
                        <strong>STORE</strong>
                        <span>YOUR STORY</span>
                    </div>
                    <span class="seller-art-star">✧</span>
                </div>
            </section>

            {{-- STORE IDENTITY --}}
            <section class="seller-store-strip">
                <div class="seller-store-avatar">
                    @if ($profile->avatar)
                        <img src="{{ asset('storage/' . $profile->avatar) }}" alt="{{ $profile->full_name }}">
                    @else
                        <span>{{ strtoupper(substr($store->name, 0, 1)) }}</span>
                    @endif
                </div>

                <div class="seller-store-info">
                    <span>YOUR STORE</span>
                    <h2>{{ $store->name }}</h2>
                    <p>
                        {{ $store->store_type === 'official' ? 'Official Store' : 'Reseller Store' }}
                        <span>·</span>
                        <span class="seller-store-status">● {{ ucfirst($store->status) }}</span>
                    </p>
                </div>

                <div class="seller-store-note">
                    <span>♡</span>
                    <p>Your journey starts here.<br>Let's make it beautiful.</p>
                </div>

                @if ($store->store_type === 'reseller')
                    <div class="seller-official-upgrade-link">
                        <a href="{{ route('seller.official-upgrade') }}">
                            Want to become an Official Store? Register here →
                        </a>
                    </div>
                @endif

            </section>

            {{-- STATISTICS --}}
            <section class="seller-stat-section">
                <div class="seller-section-heading">
                    <div>
                        <span class="seller-section-eyebrow">A LITTLE OVERVIEW</span>
                        <h2>Your store at a glance</h2>
                    </div>
                    <span class="seller-heading-decoration">✳</span>
                </div>

                <div class="seller-stat-grid">

                    <article class="seller-stat-card stat-cream">
                        <div class="seller-stat-top">
                            <span>Total Sold</span>
                            <span class="seller-stat-icon">♡</span>
                        </div>
                        <strong>{{ number_format($totalSold) }}</strong>
                        <small>Units sold</small>
                    </article>

                    <article class="seller-stat-card stat-pink">
                        <div class="seller-stat-top">
                            <span>Followers</span>
                            <span class="seller-stat-icon">✿</span>
                        </div>
                        <strong>{{ number_format($totalFollowers) }}</strong>
                        <small>People following your store</small>
                    </article>

                    <article class="seller-stat-card stat-lilac">
                        <div class="seller-stat-top">
                            <span>Draft Products</span>
                            <span class="seller-stat-icon">✎</span>
                        </div>
                        <strong>{{ $draftProducts }}</strong>
                        <small>Still waiting to be published</small>
                    </article>

                    <article class="seller-stat-card stat-rose">
                        <div class="seller-stat-top">
                            <span>Low Stock</span>
                            <span class="seller-stat-icon">!</span>
                        </div>
                        <strong>{{ $lowStockProducts }}</strong>
                        <small>Products with 5 or fewer items</small>
                    </article>

                </div>
            </section>

            {{-- RECENT PRODUCTS --}}
            <section class="seller-recent-section">
                <div class="seller-section-heading">
                    <div>
                        <span class="seller-section-eyebrow">YOUR BEST PERFORMERS</span>
                        <h2>Best-selling products</h2>
                    </div>
                    <span class="seller-heading-decoration">✧</span>
                </div>

                @forelse ($bestSellingProducts as $product)
                    <article class="seller-product-row">
                        <div class="seller-product-image">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <span>✿</span>
                            @endif
                        </div>

                        <div class="seller-product-details">
                            <h3>{{ $product->name }}</h3>
                            <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>

                        <div class="seller-product-stock">
                            Sold <strong>{{ $product->sold_count }}</strong>
                        </div>
                    </article>
                @empty
                    <p>Belum ada produk terjual.</p>
                @endforelse
            </section>

            {{-- BOTTOM NOTE --}}
            <section class="seller-bottom-note">
                <span>✧</span>
                <p>
                    A little progress every day makes a lovely business.
                    <em>Keep growing, bestie.</em>
                </p>
                <span>✧</span>
            </section>

        </main>
    </div>

@endsection
