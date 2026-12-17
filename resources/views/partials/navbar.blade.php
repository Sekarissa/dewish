<header class="site-header">
    <div class="announcement">
        A LITTLE BEAUTY, A LOT OF CONFIDENCE.
    </div>

    <nav class="navbar">
        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/dewish-logo.png') }}" alt="DEWISH Logo">
        </a>

        {{-- NAVIGATION --}}
        <div class="nav-links" id="navLinks">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('brands') }}">Brands</a>
            <a href="{{ route('deals') }}">Deals</a>
            <a href="{{ route('ingredients.index') }}">Ingredients</a>
            <a href="{{ auth()->check() ? route('support.index') : route('login') }}">
                Customer Service
            </a>

            <a href="{{ route('compare') }}" class="{{ auth()->check() ? '' : 'guest-login-link' }}"
                @guest data-login-required="true" @endguest>
                Compare
            </a>
        </div>

        <div class="nav-actions">

            {{-- GLOBAL SEARCH BUTTON --}}
            <button type="button" class="nav-icon nav-search-toggle" id="globalSearchToggle" aria-label="Open search"
                aria-expanded="false">

                <svg viewBox="0 0 24 24">
                    <circle cx="10.8" cy="10.8" r="6.8" />
                    <path d="m16 16 5 5" />
                </svg>
            </button>

            {{-- WISHLIST --}}
            <a href="{{ auth()->check() ? route('wishlist') : route('login') }}" class="nav-icon" aria-label="Wishlist">

                <svg viewBox="0 0 24 24">
                    <path
                        d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11a4.7 4.7 0 0 1 8.8-2.2 4.7 4.7 0 0 1 8.8 2.2Z" />
                </svg>
            </a>

            {{-- ACCOUNT --}}
            <div class="account-dropdown">
                <button type="button" class="nav-icon account-trigger" aria-label="Account">

                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="3.5" />
                        <path d="M4.5 21c.5-4.2 3.3-6.5 7.5-6.5s7 2.3 7.5 6.5" />
                    </svg>
                </button>

                <div class="account-dropdown-menu">
                    @auth
                        <a href="{{ route('account') }}">My Account</a>

                        <div class="dropdown-divider"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="dropdown-logout">
                                Sign Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Sign In</a>
                        <a href="{{ route('register') }}">Create Account</a>
                    @endauth
                </div>
            </div>

            {{-- CHAT HISTORY --}}
            @auth
                <a href="{{ route('chats.index') }}" class="nav-icon" aria-label="Chat History" title="Chat History">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-6.5a7.5 7.5 0 1 1 17-3Z" />
                        <path d="M8 11h8M8 14.5h5" />
                    </svg>
                </a>
            @endauth

            {{-- CART --}}
            <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="nav-icon cart-link"
                aria-label="Shopping bag">

                <svg viewBox="0 0 24 24">
                    <path d="M5 8h14l1 13H4L5 8Z" />
                    <path d="M9 9V6a3 3 0 0 1 6 0v3" />
                </svg>

                @auth
                    <span id="cartCount">0</span>
                @endauth
            </a>

            {{-- SELLER CENTER --}}
            <a href="{{ url('/seller-center') }}" class="nav-seller-center">

                <span class="seller-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 10.5 5 4h14l2 6.5" />
                        <path d="M4 10v10h16V10" />
                        <path d="M9 20v-6h6v6" />
                        <path d="M3 10.5a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0" />
                    </svg>
                </span>

                <span class="seller-text">
                    <small>GROW WITH DEWISH</small>
                    <strong>Seller Center</strong>
                </span>

                <span class="seller-arrow">↗</span>
            </a>

        </div>

        {{-- MOBILE MENU --}}
        <button class="mobile-menu-toggle" id="menuToggle" aria-label="Open menu" type="button">
            ☰
        </button>
    </nav>

    {{-- GLOBAL SEARCH OVERLAY --}}
    <div class="search-overlay" id="globalSearchPanel">

        <div class="search-overlay-backdrop" data-close-search></div>

        <div class="search-overlay-content">

            <div class="search-overlay-top">
                <span>FIND YOUR BEAUTY FAVORITES</span>

                <button type="button" id="closeGlobalSearch" class="search-close" aria-label="Close search">
                    &times;
                </button>
            </div>

            <form action="{{ route('global.search') }}" method="GET" class="search-overlay-form">

                <svg viewBox="0 0 24 24">
                    <circle cx="10.8" cy="10.8" r="6.8" />
                    <path d="m16 16 5 5" />
                </svg>

                <input type="search" name="search" id="globalSearchInput" placeholder="What are you looking for?"
                    autocomplete="off" required>

                <button type="submit">SEARCH</button>
            </form>

            <div class="search-suggestions">

                <div class="suggestion-heading">
                    <span>POPULAR SEARCHES</span>
                    <span class="suggestion-sparkle">✳</span>
                </div>

                <div class="search-tags">
                    @foreach (['Skincare', 'Sunscreen', 'Niacinamide', 'Lip Tint', 'Serum', 'Moisturizer'] as $term)
                        <button type="button" class="search-tag" data-search-term="{{ $term }}">
                            {{ $term }}
                        </button>
                    @endforeach
                </div>

                <div class="trending-search">
                    <span class="trending-label">
                        A LITTLE BEAUTY INSPIRATION
                    </span>

                    <p>Discover something lovely for your skin today.</p>
                </div>

            </div>
        </div>
    </div>
</header>
