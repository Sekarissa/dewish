@extends('layouts.app')

@section('title', 'Brands & Stores — DEWISH')

@section('content')

    @include('partials.navbar')

    <main class="brands-page">

        <section class="brands-hero">
            <div class="brands-hero-decoration brands-deco-one">✿</div>
            <div class="brands-hero-decoration brands-deco-two">✳</div>
            <div class="brands-hero-decoration brands-deco-three">♡</div>
            <div class="brands-hero-decoration brands-deco-four">✧</div>

            <div class="brands-hero-content">
                <span class="brands-eyebrow">
                    <span>✦</span> YOUR BEAUTY, YOUR FAVORITE STORES <span>✦</span>
                </span>

                <h1>
                    A little place for<br>
                    <span>beauty lovers.</span>
                </h1>

                <p>
                    Meet the stores, discover new favorites<br>
                    and find your next beauty obsession.
                </p>

                <a href="#storeDirectory" class="brands-explore-btn">
                    EXPLORE OUR STORES <span>↗</span>
                </a>
            </div>

            <div class="brands-hero-sticker">
                <span>BEAUTY</span>
                <strong>♡</strong>
                <span>BESTIES</span>
            </div>

            <div class="brands-hero-flower">✿</div>
        </section>

        <section class="brands-catalog" id="storeDirectory">

            <div class="brands-heading">
                <div>
                    <span class="brands-section-label">THE DEWISH DIRECTORY</span>
                    <h2>Meet the <em>beauty crew.</em></h2>
                    <p>Your favorite beauty destinations, all in one place.</p>
                </div>

                <div class="brands-heading-decoration">♡</div>
            </div>

            <div class="brands-toolbar">

                <div class="brands-search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="storeSearch" placeholder="Find your favorite store..." autocomplete="off">
                </div>

                <div class="brands-filters">
                    <button type="button" class="brand-filter active" data-filter="all">
                        All Stores
                    </button>

                    <button type="button" class="brand-filter" data-filter="official">
                        ✦ Official Store
                    </button>

                    <button type="button" class="brand-filter" data-filter="reseller">
                        ♡ Reseller
                    </button>
                </div>

            </div>

            <div class="brands-directory-meta">
                <span>YOUR NEXT BEAUTY FIND IS WAITING...</span>
                <span id="storeResultCount">{{ $stores->count() }} STORES</span>
            </div>

            <div class="brands-grid" id="brandsGrid">

                @forelse ($stores as $store)
                    <a href="{{ route('store.show', $store->slug) }}" class="brand-card"
                        data-name="{{ strtolower($store->name) }}"
                        data-type="{{ strtolower($store->store_type ?? 'reseller') }}">

                        <div class="brand-card-top">
                            <span class="brand-card-number">
                                NO. {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="brand-card-heart">♡</span>
                        </div>

                        <div class="brand-profile-image">
                            @if (!empty($store->seller_avatar))
                                <img src="{{ asset('storage/' . $store->seller_avatar) }}" alt="{{ $store->name }}"
                                    loading="lazy">
                            @else
                                <div class="brand-logo-placeholder">
                                    {{ strtoupper(substr($store->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="brand-card-info">
                            <h3>{{ $store->name }}</h3>

                            <span
                                class="brand-store-type {{ ($store->store_type ?? 'reseller') === 'official' ? 'official' : 'reseller' }}">
                                @if (($store->store_type ?? 'reseller') === 'official')
                                    ✦ OFFICIAL STORE
                                @else
                                    ♡ RESELLER
                                @endif
                            </span>
                        </div>

                        <div class="brand-card-bottom">
                            <span>TAKE A LOOK</span>
                            <span>↗</span>
                        </div>

                    </a>

                @empty

                    <div class="brands-empty">
                        <span>♡</span>
                        <h3>It's a little quiet here!</h3>
                        <p>Our beauty directory is waiting for its first stores.</p>
                    </div>
                @endforelse

            </div>

            <div class="brands-empty" id="noSearchResult" style="display:none;">
                <span>✿</span>
                <h3>Oops, store not found!</h3>
                <p>Try another name. Your beauty bestie might be hiding.</p>
            </div>

        </section>

        <section class="brands-bottom-banner">
            <span class="brands-bottom-flower">✿</span>
            <div>
                <span>GOOD FINDS, GOOD VIBES</span>
                <h2>Find your next <em>beauty crush.</em></h2>
            </div>
            <span class="brands-bottom-heart">♡</span>
        </section>

    </main>

    @include('partials.footer')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/brands.css') }}">
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('storeSearch');
            const filterButtons = document.querySelectorAll('.brand-filter');
            const storeCards = document.querySelectorAll('.brand-card');
            const noResult = document.getElementById('noSearchResult');
            const resultCount = document.getElementById('storeResultCount');

            if (!searchInput || !noResult || !resultCount) return;

            let activeFilter = 'all';

            function filterStores() {
                const keyword = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                storeCards.forEach(function(card) {
                    const name = card.dataset.name || '';
                    const type = card.dataset.type || 'reseller';

                    const matchesSearch = name.includes(keyword);
                    const matchesFilter =
                        activeFilter === 'all' || type === activeFilter;

                    const visible = matchesSearch && matchesFilter;

                    card.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                noResult.style.display =
                    visibleCount === 0 && storeCards.length > 0 ? 'block' : 'none';

                resultCount.textContent =
                    visibleCount + (visibleCount === 1 ? ' STORE' : ' STORES');
            }

            searchInput.addEventListener('input', filterStores);

            filterButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    filterButtons.forEach(function(item) {
                        item.classList.remove('active');
                    });

                    button.classList.add('active');
                    activeFilter = button.dataset.filter;

                    filterStores();
                });
            });
        });
    </script>
@endpush
