<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="logo">dewish<span>.</span></a>
            <p>Your beauty space, your rules. Discover products, explore brands, and find your next beauty favorite.</p>
        </div>

        <div class="footer-column">
            <h4>EXPLORE</h4>
            <a href="{{ url('/#shopProducts') }}">Shop All</a>
            <a href="{{ route('categories') }}">Categories</a>
            <a href="{{ route('brands') }}">Brands</a>
            <a href="{{ route('deals') }}">Deals</a>
        </div>

        <div class="footer-column">
            <h4>DISCOVER</h4>
            <a href="{{ route('ingredients.index') }}">Ingredients</a>
            <a href="{{ route('login') }}">My Account</a>
            <a href="{{ route('register') }}">Join DEWISH</a>
        </div>

        <div class="footer-column">
            <h4>LET'S CONNECT</h4>
            <a href="#">
                Contact Us
                +62 82162961621
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© {{ date('Y') }} DEWISH. ALL RIGHTS RESERVED.</span>
        <span>MADE FOR YOUR BEAUTY JOURNEY ♡</span>
    </div>
</footer>
