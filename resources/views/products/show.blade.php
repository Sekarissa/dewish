@extends('layouts.app')


@section('title', $product->name . ' — DEWISH')

@section('content')
    @include('partials.navbar')

    @php
        $productImage = $product->image
            ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                ? $product->image
                : asset('storage/' . $product->image))
            : null;

        $brandName = $product->brand?->name ?? $product->store->name;
        $categoryName = $product->category?->name ?? 'Beauty';
        $storeName = $product->store->name;
        $averageRating = $averageRating ?? 0;

        $storeAvatar = $product->store->logo ?: $product->store->user?->sellerProfile?->avatar;

        $storeAvatarUrl = $storeAvatar
            ? (\Illuminate\Support\Str::startsWith($storeAvatar, ['http://', 'https://'])
                ? $storeAvatar
                : asset('storage/' . $storeAvatar))
            : null;
    @endphp

    <main class="product-detail-page">

        <div class="product-breadcrumb">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('shop') }}">Shop</a> /
            <span>{{ $product->name }}</span>
        </div>

        <section class="product-detail-layout">

            <div class="detail-gallery">
                <div class="detail-main-image">
                    @if ($productImage)
                        <img src="{{ $productImage }}" alt="{{ $product->name }}">
                    @else
                        <div class="detail-image-placeholder">
                            <span>DEWISH BEAUTY</span>
                        </div>
                    @endif

                    <span class="detail-image-label">THE BEAUTY EDIT</span>
                </div>

                <div class="detail-image-caption">
                    <span>01 / PRODUCT SPOTLIGHT</span>
                    <span>Beauty, your way.</span>
                </div>
            </div>

            <div class="detail-information">

                <span class="eyebrow">{{ $categoryName }} · BEAUTY FINDS</span>

                <p class="detail-brand">{{ $brandName }}</p>

                <h1>{{ $product->name }}</h1>

                <div class="detail-rating">
                    <span class="stars">★★★★★</span>
                    <strong>{{ number_format($averageRating, 1) }}</strong>
                    <span>({{ $reviewCount }} reviews)</span>
                </div>

                <div class="detail-price">
                    <strong id="detailPrice">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </strong>

                    @if ($product->old_price && $product->old_price > $product->price)
                        <del>
                            Rp{{ number_format($product->old_price, 0, ',', '.') }}
                        </del>

                        <span class="detail-discount">
                            {{ round((1 - $product->price / $product->old_price) * 100) }}% OFF
                        </span>
                    @endif
                </div>

                <p class="detail-description">
                    {{ $product->description }}
                </p>

                <div class="detail-store">
                    <div class="store-avatar">
                        @if ($storeAvatarUrl)
                            <img src="{{ $storeAvatarUrl }}" alt="{{ $storeName }}">
                        @else
                            {{ strtoupper(substr($storeName, 0, 1)) }}
                        @endif
                    </div>

                    <div>
                        <span>Sold by</span>
                        <strong>{{ $storeName }}</strong>
                        <small>{{ ucfirst($product->store->store_type ?? 'Beauty') }} Store</small>
                    </div>

                    <div class="detail-store-actions">
                        <a href="{{ route('store.show', ['slug' => $product->store->slug]) }}">
                            Visit Store
                        </a>

                        @auth
                            @if (auth()->id() !== $product->store->user_id)
                                <a class="chat-seller-link"
                                    href="{{ route('chats.start', ['storeSlug' => $product->store->slug]) }}">
                                    Chat Seller
                                </a>
                            @endif
                        @else
                            <a class="chat-seller-link" href="{{ route('login', ['redirect' => url()->current()]) }}">
                                Chat Seller
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="detail-option">
                    <label>Quantity</label>

                    <div class="quantity-control">
                        <button type="button" id="quantityMinus">−</button>
                        <span id="detailQuantity">1</span>
                        <button type="button" id="quantityPlus">+</button>
                    </div>

                    <small>{{ $product->stock }} items available</small>
                </div>

                <div class="detail-actions">
                    @auth
                        <button type="button" class="detail-add-cart" id="detailAddCart">
                            Add to bag →
                        </button>
                    @else
                        <button type="button" class="detail-add-cart"
                            onclick="window.location.href='{{ route('login', ['redirect' => url()->current()]) }}'">
                            Sign in to add to bag →
                        </button>
                    @endauth
                </div>

                <button type="button" class="detail-wishlist" id="detailWishlist">
                    ♡
                </button>
            </div>

            <div class="detail-extra">
                <span>♡ Beauty made simple</span>
                <span>✦ Carefully selected products</span>
                <span>↗ Secure shopping experience</span>
            </div>

        </section>

        <section class="product-description-section">
            <div class="section-heading">
                <span class="eyebrow">GET TO KNOW YOUR BEAUTY FIND</span>
                <h2>A little more <em>about it.</em></h2>
            </div>

            <div class="product-info-grid">
                <article>
                    <span>01</span>
                    <h3>About This Product</h3>
                    <p>{{ $product->description }}</p>
                </article>

                <article>
                    <span>02</span>
                    <h3>Category</h3>
                    <p>{{ $categoryName }}</p>
                </article>

                <article>
                    <span>03</span>
                    <h3>Product Details</h3>
                    <p>
                        Product: {{ $product->name }}<br>
                        Brand: {{ $brandName }}<br>
                        Store: {{ $storeName }}
                    </p>
                </article>
            </div>
        </section>

        <section class="product-reviews-section" id="reviews">
            <div class="reviews-heading">
                <div>
                    <span class="eyebrow">REAL WORDS, REAL BEAUTY</span>
                    <h2>Love it? <em>Review it.</em></h2>
                    <p>Share your experience with the DEWISH community.</p>
                </div>

                <div class="review-score">
                    <strong>{{ number_format($averageRating, 1) }}</strong>
                    <span class="stars">★★★★★</span>
                    <small>{{ $reviewCount }} reviews</small>
                </div>
            </div>

            <div class="review-layout">

                <div id="reviewList">
                    @forelse($reviews as $review)
                        <div class="review-card">
                            <h4>{{ $review->user?->name ?? 'Beauty Bestie' }}</h4>

                            <div class="review-stars">
                                {{ str_repeat('★', (int) $review->rating) }}
                                {{ str_repeat('☆', 5 - (int) $review->rating) }}
                            </div>

                            @if ($review->title)
                                <h5>{{ $review->title }}</h5>
                            @endif

                            <p>{{ $review->comment }}</p>

                            @if ($review->image)
                                <img src="{{ asset('storage/' . $review->image) }}" alt="Foto review"
                                    style="max-width: 150px;">
                            @endif
                        </div>
                    @empty
                        <p>Belum ada review untuk produk ini.</p>
                    @endforelse
                </div>

                <div class="write-review">
                    <span class="eyebrow">YOUR EXPERIENCE MATTERS</span>
                    <h3>Write a review</h3>

                    @auth
                        @if ($reviewableOrderItems->isNotEmpty())

                            @if (session('review_success'))
                                <div class="alert alert-success">
                                    {{ session('review_success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif

                            @auth
                                @if ($reviewableOrderItems->isNotEmpty())
                                    <form action="{{ route('reviews.store', $product->id) }}" method="POST"
                                        enctype="multipart/form-data" id="reviewForm">
                                        @csrf

                                        <div>
                                            <label>Pilih pembelian yang ingin direview</label>
                                            <select name="order_item_id" required>
                                                <option value="">Pilih pembelian</option>
                                                @foreach ($reviewableOrderItems as $item)
                                                    <option value="{{ $item->id }}">
                                                        Pesanan {{ $item->order_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label>Rating</label>
                                            <select name="rating" required>
                                                <option value="">Pilih rating</option>
                                                <option value="5">★★★★★ - Excellent</option>
                                                <option value="4">★★★★ - Good</option>
                                                <option value="3">★★★ - Average</option>
                                                <option value="2">★★ - Poor</option>
                                                <option value="1">★ - Very Poor</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label>Judul review</label>
                                            <input type="text" name="title" value="{{ old('title') }}"
                                                placeholder="Judul review (opsional)">
                                        </div>

                                        <div>
                                            <label>Ceritakan pengalamanmu</label>
                                            <textarea name="comment" required maxlength="3000" placeholder="Share your beauty experience...">{{ old('comment') }}</textarea>
                                        </div>

                                        <div>
                                            <label>Foto produk (opsional)</label>
                                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                                        </div>

                                        <button type="submit">Publish Review</button>
                                    </form>
                                @else
                                    <p>
                                        Kamu perlu menyelesaikan pembelian produk ini sebelum
                                        bisa memberikan review.
                                    </p>
                                @endif
                            @else
                                <p>
                                    Silakan <a href="{{ route('login') }}">login</a>
                                    untuk memberikan review.
                                </p>
                            @endauth
                        @else
                            <p class="review-note">
                                You can write a review after purchasing and completing an order for this product.
                            </p>
                        @endif
                    @else
                        <p class="review-note">
                            Please sign in and complete a purchase before writing a review.
                        </p>

                        <a href="{{ route('login', ['redirect' => url()->current() . '#reviews']) }}">
                            Sign in to review →
                        </a>
                    @endauth

                    @if (session('review_success'))
                        <p class="review-note" style="color:#4c875e;">
                            {{ session('review_success') }}
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <section class="more-from-store" id="more-from-store">
            <span class="eyebrow">MORE BEAUTY TO LOVE</span>
            <h2>More from <em>{{ $storeName }}.</em></h2>
            <a href="{{ route('shop') }}">Explore all products →</a>
        </section>

    </main>

    @include('partials.footer')
@endsection


@push('styles')
    <style>
        .product-detail-page {
            background: #fff;
            color: #4B182B;
            padding: 35px 7%;
        }

        .product-breadcrumb {
            font-size: 12px;
            color: #927b80;
            margin-bottom: 35px;
        }

        .product-breadcrumb a {
            color: inherit;
            text-decoration: none;
        }

        .product-detail-layout {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 8%;
            align-items: start;
        }

        .detail-main-image {
            position: relative;
            background: #F5EEE5;
            min-height: 570px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .detail-main-image img {
            width: 100%;
            height: 570px;
            object-fit: cover;
        }

        .detail-image-placeholder {
            width: 100%;
            height: 570px;
            display: grid;
            place-items: center;
            font: italic 32px 'Playfair Display', serif;
            color: #6F263D;
        }

        .detail-image-label {
            position: absolute;
            bottom: 25px;
            left: 25px;
            background: #fff;
            padding: 12px 18px;
            font-size: 10px;
            letter-spacing: 2px;
            transform: rotate(-4deg);
        }

        .detail-image-caption {
            display: flex;
            justify-content: space-between;
            padding: 13px 0;
            color: #947c80;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .detail-information {
            padding: 15px 0;
        }

        .detail-information .eyebrow,
        .eyebrow {
            font-size: 10px;
            letter-spacing: 2px;
            color: #A36D7C;
        }

        .detail-brand {
            margin: 25px 0 8px;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .detail-information h1 {
            font: 500 clamp(32px, 4vw, 53px)/1.12 'Playfair Display', serif;
            margin: 0 0 18px;
        }

        .detail-rating {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            color: #8D747A;
        }

        .stars {
            color: #B77942;
            letter-spacing: 2px;
        }

        .detail-price {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0 17px;
        }

        .detail-price strong {
            font-size: 25px;
        }

        .detail-price del {
            color: #AA969A;
            font-size: 14px;
        }

        .detail-discount {
            background: #E8C5CD;
            padding: 5px 8px;
            font-size: 10px;
            font-weight: 700;
        }

        .detail-description {
            color: #806C70;
            line-height: 1.8;
            font-size: 13px;
            max-width: 470px;
        }

        .detail-store {
            margin: 25px 0;
            padding: 17px;
            background: #F8F3EF;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .store-avatar {
            background: #6F263D;
            color: white;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font: 22px 'Playfair Display', serif;
        }

        .detail-store div:nth-child(2) {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .detail-store span,
        .detail-store small {
            font-size: 10px;
            color: #9B8589;
        }

        .detail-store strong {
            font-size: 12px;
        }

        .detail-store a {
            color: #6F263D;
            font-size: 11px;
            text-decoration: none;
        }

        .detail-option {
            margin: 25px 0;
        }

        .detail-option>label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .size-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .size-option {
            border: 1px solid #E4D6D3;
            background: white;
            padding: 12px 19px;
            color: #6F263D;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
        }

        .size-option.active {
            border: 1px solid #6F263D;
            background: #F5EEE5;
        }

        .quantity-control {
            display: inline-flex;
            align-items: center;
            border: 1px solid #E4D6D3;
        }

        .quantity-control button {
            border: 0;
            background: transparent;
            color: #6F263D;
            padding: 10px 16px;
            cursor: pointer;
            font-size: 17px;
        }

        .quantity-control span {
            min-width: 25px;
            text-align: center;
            font-size: 13px;
        }

        .detail-option>small {
            margin-left: 12px;
            color: #927b80;
            font-size: 11px;
        }

        .detail-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .detail-add-cart {
            flex: 1;
            background: #6F263D;
            color: white;
            border: 0;
            padding: 17px;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .detail-wishlist {
            width: 55px;
            border: 1px solid #6F263D;
            background: white;
            color: #6F263D;
            font-size: 25px;
            cursor: pointer;
        }

        .detail-extra {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 22px;
            color: #927b80;
            font-size: 10px;
        }

        .product-description-section,
        .product-reviews-section {
            padding: 100px 0 40px;
        }

        .section-heading h2,
        .reviews-heading h2,
        .more-from-store h2 {
            font: 500 clamp(30px, 4vw, 46px) 'Playfair Display', serif;
            margin: 12px 0;
        }

        .section-heading h2 em,
        .reviews-heading h2 em,
        .more-from-store h2 em {
            color: #A85D73;
        }

        .product-info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .product-info-grid article {
            background: #F8F3EF;
            padding: 28px;
            min-height: 180px;
        }

        .product-info-grid article>span {
            font-size: 11px;
            color: #A85D73;
        }

        .product-info-grid h3 {
            font: 23px 'Playfair Display', serif;
            margin: 20px 0 10px;
        }

        .product-info-grid p {
            color: #887579;
            font-size: 12px;
            line-height: 1.8;
        }

        .reviews-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            margin-bottom: 40px;
        }

        .reviews-heading p {
            color: #927b80;
            font-size: 13px;
        }

        .review-score {
            min-width: 145px;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .review-score strong {
            font: 50px 'Playfair Display', serif;
        }

        .review-score small {
            color: #927b80;
            font-size: 11px;
        }

        .review-layout {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 55px;
        }

        .review-card {
            padding: 22px 0;
            border-bottom: 1px solid #EDE3DF;
        }

        .review-card-top {
            display: flex;
            justify-content: space-between;
        }

        .review-card-top strong {
            font-size: 13px;
        }

        .review-card small {
            display: block;
            color: #A18C90;
            margin: 8px 0;
            font-size: 10px;
        }

        .review-card p {
            font-size: 13px;
            color: #806C70;
            line-height: 1.7;
        }

        .write-review {
            background: #F8F3EF;
            padding: 28px;
        }

        .write-review h3 {
            font: 27px 'Playfair Display', serif;
            margin: 12px 0 22px;
        }

        .write-review label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin: 15px 0 8px;
        }

        .write-review input,
        .write-review textarea {
            width: 100%;
            border: 1px solid #E4D6D3;
            background: white;
            padding: 13px;
            font: inherit;
            font-size: 12px;
            box-sizing: border-box;
            outline-color: #A85D73;
        }

        .review-star-picker {
            display: flex;
            gap: 7px;
        }

        .review-star-picker button {
            border: 0;
            background: transparent;
            color: #D8C8C1;
            font-size: 26px;
            cursor: pointer;
        }

        .review-star-picker button.selected {
            color: #B77942;
        }

        .submit-review {
            width: 100%;
            padding: 15px;
            background: #6F263D;
            color: white;
            border: 0;
            margin-top: 15px;
            cursor: pointer;
        }

        .review-note {
            display: block;
            color: #927b80;
            line-height: 1.6;
            margin-top: 12px;
            font-size: 10px;
        }

        .more-from-store {
            padding: 65px 0;
            margin-top: 50px;
            border-top: 1px solid #EDE3DF;
        }

        .more-from-store>a {
            display: inline-block;
            color: #6F263D;
            margin-top: 12px;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .product-detail-page {
                padding: 25px 5%;
            }

            .product-detail-layout,
            .review-layout {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .detail-main-image,
            .detail-main-image img,
            .detail-image-placeholder {
                min-height: 380px;
                height: 380px;
            }

            .product-info-grid {
                grid-template-columns: 1fr;
            }

            .reviews-heading {
                align-items: flex-start;
            }
        }
    </style>
@endpush


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const priceElement = document.getElementById('detailPrice');
            const quantityText = document.getElementById('detailQuantity');

            let quantity = 1;

            function formatPrice(price) {
                return 'Rp' + new Intl.NumberFormat('id-ID').format(price);
            }

            document.getElementById('quantityMinus').addEventListener('click', function() {
                quantity = Math.max(1, quantity - 1);
                quantityText.textContent = quantity;
            });

            document.getElementById('quantityPlus').addEventListener('click', function() {
                quantity = Math.min(Number(@json($product->stock)), quantity + 1);
                quantityText.textContent = quantity;
            });


            const addCartButton = document.getElementById('detailAddCart');

            if (addCartButton) {
                addCartButton.addEventListener('click', function() {
                    const stock = Number(@json($product->stock));

                    if (stock < 1) {
                        alert('Sorry, this product is out of stock.');
                        return;
                    }

                    if (quantity < 1 || quantity > stock) {
                        alert('Product quantity exceeds available stock.');
                        return;
                    }

                    if (typeof window.DEWISH_ADD_TO_CART !== 'function') {
                        alert('Shopping bag is not ready. Please refresh the page.');
                        return;
                    }

                    const product = {
                        id: Number(@json($product->id)),
                        product_id: Number(@json($product->id)),
                        variant_id: null,
                        store_id: Number(@json($product->store_id)),
                        name: @json($product->name),
                        brand: @json($brandName),
                        price: Number(@json($product->price)),
                        image: @json($productImage),
                    };

                    window.DEWISH_ADD_TO_CART(product, quantity);

                    alert('Added to your beauty bag!');
                });
            }


            document.getElementById('detailWishlist').addEventListener('click', function() {
                let wishlist = JSON.parse(localStorage.getItem('dewish_wishlist') || '[]');

                const product = {
                    id: @json($product->id),
                    name: @json($product->name),
                    brand: @json($brandName),
                    price: Number(@json($product->price)),
                    image: @json($productImage),
                };

                if (!wishlist.some(item => Number(item.id) === product.id)) {
                    wishlist.push(product);
                    localStorage.setItem('dewish_wishlist', JSON.stringify(wishlist));
                    this.textContent = '♥';
                } else {
                    alert('This product is already in your wishlist.');
                }
            });

            const starButtons = document.querySelectorAll('#reviewStarPicker button');
            const ratingInput = document.getElementById('reviewRating');

            starButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const rating = Number(this.dataset.rating);

                    ratingInput.value = rating;

                    starButtons.forEach(star => {
                        star.classList.toggle(
                            'selected',
                            Number(star.dataset.rating) <= rating
                        );
                    });
                });
            });
        });
    </script>
@endpush
