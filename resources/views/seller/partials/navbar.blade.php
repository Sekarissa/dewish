{{-- TOP NAVIGATION --}}
<header class="seller-topbar">
    <a href="{{ route('home') }}" class="seller-brand">
        <img src="{{ asset('images/dewish-logo.png') }}" alt="DEWISH">
        <small>SELLER STUDIO</small>
    </a>

    <nav class="seller-topnav">
        <a href="{{ route('seller.dashboard') }}" class="{{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
            Overview
        </a>

        <a href="{{ route('seller.products.index') }}"
            class="{{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
            My Products
        </a>

        <a href="{{ route('seller.orders.index') }}"
            class="{{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
            Orders
        </a>


        <a href="{{ route('seller.vouchers.index') }}"
            class="{{ request()->routeIs('seller.vouchers.*') ? 'active' : '' }}">
            <span>Vouchers</span>
        </a>

        <a href="{{ route('seller.chats.index') }}"
            class="{{ request()->routeIs('seller.chats.*') ? 'active' : '' }}">
            Chats
        </a>
    </nav>

    <div class="seller-topbar-right">
        <span class="seller-account-label">
            {{ auth()->user()->sellerProfile?->full_name ?: auth()->user()->name }}
        </span>

        <a href="{{ route('seller.profile.edit') }}" class="seller-marketplace-link">
            Edit Profile
        </a>

        <a href="{{ route('home') }}" class="seller-marketplace-link">
            Visit DEWISH ↗
        </a>
    </div>
</header>
