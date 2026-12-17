@extends('layouts.app')

@section('title', 'Beauty Deals — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="inner-page">

        {{-- CAMPAIGN BANNER --}}
        <section class="deals-hero">
            <div class="deals-copy">
                @if ($campaign)
                    <span class="eyebrow">
                        {{ strtoupper($campaign->name) }}
                    </span>

                    <h1>{{ $campaign->name }}</h1>

                    <p>
                        {{ $campaign->description ?: 'Your favorite beauty finds, now with a little extra love.' }}
                    </p>

                    <a href="{{ route('shop') }}" class="dark-button">
                        EXPLORE THE SHOP ↗
                    </a>
                @else
                    <span class="eyebrow">A LITTLE TREAT FOR YOU</span>

                    <h1>
                        Good beauty.<br>
                        <em>Better prices.</em>
                    </h1>

                    <p>
                        Your favorite beauty finds, now with a little extra love.
                    </p>

                    <a href="#deal-vouchers" class="dark-button">
                        EXPLORE VOUCHERS ↗
                    </a>
                @endif
            </div>

            <div class="deals-art">
                @if ($campaign && $campaign->banner)
                    <img class="campaign-banner" src="{{ asset('storage/' . $campaign->banner) }}"
                        alt="{{ $campaign->name }}">
                @else
                    <span class="deal-sticker">
                        BEAUTY<br>DEALS!
                    </span>

                    <span class="deal-big-number">
                        SAVE<small>♡</small>
                    </span>

                    <span class="deal-caption">
                        A LITTLE TREAT<br>FOR YOUR BEAUTY ROUTINE.
                    </span>
                @endif
            </div>
        </section>

        {{-- AVAILABLE VOUCHERS --}}
        <section class="catalog-section" id="deal-vouchers">

            <div class="catalog-heading">
                <div>
                    <span class="eyebrow">A LITTLE SOMETHING FOR YOU</span>
                    <h2>Vouchers worth claiming</h2>
                </div>

                <span class="result-count">
                    {{ $vouchers->count() }} AVAILABLE VOUCHERS
                </span>
            </div>

            <div class="voucher-deals-grid">
                @forelse ($vouchers as $voucher)
                    @php
                        $isClaimed = in_array($voucher->id, $claimedVoucherIds ?? []);

                        $discountLabel = match ($voucher->discount_type) {
                            'percent', 'shipping_percent' => rtrim(
                                rtrim(number_format((float) $voucher->discount_value, 2), '0'),
                                '.',
                            ) . '% OFF',

                            'fixed', 'shipping_fixed' => 'Rp' .
                                number_format((float) $voucher->discount_value, 0, ',', '.') .
                                ' OFF',

                            'free_shipping' => 'FREE SHIPPING',

                            default => 'SPECIAL OFFER',
                        };

                        $voucherTypeLabel = $voucher->type === 'shipping' ? 'SHIPPING VOUCHER' : 'PRODUCT VOUCHER';
                    @endphp

                    <article class="voucher-deal-card">
                        <div class="voucher-deal-top">
                            <span class="voucher-deal-type">
                                {{ $voucherTypeLabel }}
                            </span>

                            <span class="voucher-deal-discount">
                                {{ $discountLabel }}
                            </span>
                        </div>

                        <div class="voucher-deal-body">
                            <h3>{{ $voucher->name }}</h3>

                            @if ($voucher->description)
                                <p>{{ $voucher->description }}</p>
                            @endif

                            <div class="voucher-deal-source">
                                @if ($voucher->store)
                                    <span>From</span>
                                    <a href="{{ route('store.show', $voucher->store->slug) }}">
                                        {{ $voucher->store->name }}
                                    </a>
                                @else
                                    <span>From</span>
                                    <strong>DEWISH Official</strong>
                                @endif
                            </div>

                            <div class="voucher-deal-details">
                                @if ((float) $voucher->minimum_purchase > 0)
                                    <span>
                                        Min. purchase:
                                        Rp{{ number_format((float) $voucher->minimum_purchase, 0, ',', '.') }}
                                    </span>
                                @endif

                                @if ($voucher->maximum_discount !== null)
                                    <span>
                                        Max. discount:
                                        Rp{{ number_format((float) $voucher->maximum_discount, 0, ',', '.') }}
                                    </span>
                                @endif

                                @if ($voucher->ends_at)
                                    <span>
                                        Valid until {{ $voucher->ends_at->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <div class="voucher-deal-code">
                                <span>VOUCHER CODE</span>
                                <strong>{{ $voucher->code }}</strong>
                            </div>

                            @auth
                                @if ($isClaimed)
                                    <a href="{{ route('account') }}" class="voucher-claim-button is-claimed">
                                        CLAIMED · VIEW MY VOUCHERS
                                    </a>
                                @else
                                    <form action="{{ route('vouchers.claim', $voucher->id) }}" method="POST">
                                        @csrf

                                        <button type="submit" class="voucher-claim-button"
                                            {{ !$voucher->isAvailable() ? 'disabled' : '' }}>
                                            {{ $voucher->isAvailable() ? 'CLAIM VOUCHER' : 'UNAVAILABLE' }}
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="voucher-claim-button">
                                    LOGIN TO CLAIM
                                </a>
                            @endauth
                        </div>
                    </article>
                @empty
                    <div class="no-deals">
                        <span>♡</span>

                        <h3>No vouchers just yet</h3>

                        <p>
                            New beauty treats are on their way.
                            Come back soon!
                        </p>

                        <a href="{{ route('shop') }}" class="dark-button">
                            EXPLORE THE SHOP ↗
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    @include('partials.footer')
@endsection
