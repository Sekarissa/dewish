@extends('layouts.app')

@section('title', 'My Wishlist — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="commerce-page">
        <div class="commerce-heading">
            <div>
                <span class="commerce-eyebrow">THE THINGS YOU LOVE</span>
                <h1>My <em>wishlist.</em></h1>
                <p>Your saved beauty crushes, all together.</p>
            </div>
            <span class="commerce-number">02 — YOUR FAVORITES</span>
        </div>

        <section class="wishlist-grid" id="wishlistItems">
            <div class="commerce-empty">
                <span class="empty-symbol">♡</span>
                <h2>Nothing here, just yet.</h2>
                <p>Save the products you love and keep them close.</p>
                <a href="{{ route('shop') }}" class="commerce-button">
                    DISCOVER YOUR FAVORITES ↗
                </a>
            </div>
        </section>
    </main>

    @include('partials.footer')
@endsection
```
