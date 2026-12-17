@extends('layouts.app')

@section('title', 'My Shopping Bag — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="cart-page">
        <div class="cart-top">
            <span class="eyebrow">YOUR BEAUTY FINDS</span>
            <h1>My shopping <em>bag.</em></h1>
            <p>All your beauty favorites, gathered in one place.</p>
        </div>

        <div class="cart-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <span>Shopping Bag</span>
        </div>

        <div class="cart-content">
            <section class="cart-items-section">
                <div class="cart-section-heading">
                    <h2>Your items <span id="cartItemCount">(0)</span></h2>
                    <button id="clearCart" class="clear-cart">Clear bag</button>
                </div>

                <div id="cartItems" class="cart-items">
                    <div class="cart-empty">
                        <span class="empty-icon">♡</span>
                        <h3>Your bag is feeling lonely.</h3>
                        <p>Looks like you haven't found your beauty favorites yet.</p>
                        <a href="{{ route('shop') }}" class="cart-shop-btn">Explore products</a>
                    </div>
                </div>
            </section>

            <aside class="cart-summary">
                <span class="eyebrow">THE TOTAL</span>
                <h2>Order summary</h2>

                <div class="summary-line">
                    <span>Selected items</span>
                    <strong id="summaryCount">0</strong>
                </div>

                <div class="summary-line">
                    <span>Subtotal</span>
                    <strong id="cartSubtotal">Rp0</strong>
                </div>

                <div class="summary-line">
                    <span>Shipping</span>
                    <span>Calculated at checkout</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong id="cartTotal">Rp0</strong>
                </div>

                <a href="{{ route('checkout') }}" id="checkoutButton" class="checkout-btn">
                    Continue to checkout <span>→</span>
                </a>

                <p class="cart-note">♡ A little treat for yourself never hurts.</p>

                <a href="{{ route('shop') }}" class="continue-shopping">
                    ← Continue shopping
                </a>
            </aside>
        </div>
    </main>

    @include('partials.footer')
@endsection
