@extends('layouts.app')

@section('title', 'Checkout — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="customer-page">
        <div class="customer-heading">
            <span class="eyebrow">ALMOST YOURS</span>
            <h1>Let's make it <em>yours.</em></h1>
            <p>One last step before your beauty favorites come home.</p>
        </div>

        @if ($errors->any())
            <div class="checkout-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($cart->items->isEmpty())
            <div class="empty-state">
                <h2>Your bag is still empty.</h2>
                <p>Add some beauty favorites before checking out.</p>
                <a href="{{ route('shop') }}">Explore products</a>
            </div>
        @else
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" class="checkout-layout">
                @csrf

                <div class="checkout-form">

                    {{-- SHIPPING ADDRESS --}}
                    <section class="checkout-section">
                        <div class="checkout-section-heading">
                            <span>01</span>
                            <div>
                                <h2>Shipping Address</h2>
                                <p>Where should we send your beauty finds?</p>
                            </div>
                        </div>

                        @forelse ($addresses as $address)
                            <label class="choice-card address-choice">
                                <input type="radio" name="address_id" value="{{ $address->id }}"
                                    {{ old('address_id', $address->is_default ? $address->id : null) == $address->id ? 'checked' : '' }}
                                    required>

                                <span>
                                    <strong>
                                        {{ $address->recipient_name }}
                                        @if ($address->is_default)
                                            <small>Default address</small>
                                        @endif
                                    </strong>

                                    <small>{{ $address->phone }}</small>

                                    <small>
                                        {{ $address->label ? $address->label . ' · ' : '' }}
                                        {{ $address->full_address }},
                                        {{ $address->district }},
                                        {{ $address->city }},
                                        {{ $address->province }}
                                        {{ $address->postal_code }}
                                    </small>

                                    @if ($address->notes)
                                        <small>Note: {{ $address->notes }}</small>
                                    @endif
                                </span>
                            </label>
                        @empty
                            <p>You haven't saved a shipping address yet.</p>
                            <a href="{{ route('account.addresses.index') }}">Add shipping address</a>
                        @endforelse

                        <a href="{{ route('account.addresses.index') }}" class="manage-address-link">
                            Manage saved addresses ↗
                        </a>
                    </section>

                    {{-- DELIVERY --}}
                    <section class="checkout-section">
                        <div class="checkout-section-heading">
                            <span>02</span>
                            <div>
                                <h2>Delivery Option</h2>
                                <p>Choose how your order should arrive.</p>
                            </div>
                        </div>

                        <label class="choice-card">
                            <input type="radio" name="shipping" value="regular"
                                {{ old('shipping', 'regular') === 'regular' ? 'checked' : '' }} required>
                            <span>
                                <strong>Regular Delivery</strong>
                                <small>Estimated 2–5 working days</small>
                            </span>
                            <b>Rp{{ number_format(config('dewish.shipping.regular.fee'), 0, ',', '.') }} / store</b>
                        </label>

                        <label class="choice-card">
                            <input type="radio" name="shipping" value="express"
                                {{ old('shipping') === 'express' ? 'checked' : '' }}>
                            <span>
                                <strong>Express Delivery</strong>
                                <small>Estimated 1–2 working days</small>
                            </span>
                            <b>Rp{{ number_format(config('dewish.shipping.express.fee'), 0, ',', '.') }} / store</b>
                        </label>
                    </section>


                    {{-- MIDTRANS PAYMENT --}}
                    <section class="checkout-section">
                        <div class="checkout-section-heading">
                            <span>03</span>
                            <div>
                                <h2>Payment Method</h2>
                                <p>Choose your preferred payment method securely through Midtrans.</p>
                            </div>
                        </div>

                        <div class="choice-card">
                            <span>
                                <strong>Payment Otomatis</strong>
                                <small>
                                    Virtual Account, QRIS, E-Wallet, Credit/Debit Card,
                                    and other available methods.
                                </small>
                            </span>
                        </div>
                    </section>


                    {{-- VOUCHERS --}}
                    <section class="checkout-section">
                        <div class="checkout-section-heading">
                            <span>04</span>
                            <div>
                                <h2>Voucher & Discount</h2>
                                <p>You can use one product voucher and one shipping voucher.</p>
                            </div>
                        </div>

                        {{-- PRODUCT VOUCHER --}}
                        <div class="voucher-select-group">
                            <label for="product_voucher">Product Voucher</label>

                            <select name="product_voucher" id="product_voucher">
                                <option value="">No product voucher</option>

                                @foreach ($productVouchers as $voucher)
                                    <option value="{{ $voucher->code }}"
                                        {{ old('product_voucher') === $voucher->code ? 'selected' : '' }}>

                                        {{ $voucher->name }}
                                        —
                                        @if ($voucher->discount_type === 'percent')
                                            {{ number_format($voucher->discount_value, 0) }}% OFF
                                        @elseif ($voucher->discount_type === 'fixed')
                                            Rp{{ number_format($voucher->discount_value, 0, ',', '.') }} OFF
                                        @else
                                            {{ $voucher->discount_type }}
                                        @endif

                                        @if ($voucher->store)
                                            · {{ $voucher->store->name }}
                                        @else
                                            · DEWISH Official
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @if ($productVouchers->isEmpty())
                                <small>You don't have any claimed product vouchers.</small>
                            @endif
                        </div>

                        {{-- SHIPPING VOUCHER --}}
                        <div class="voucher-select-group">
                            <label for="shipping_voucher">Shipping Voucher</label>

                            <select name="shipping_voucher" id="shipping_voucher">
                                <option value="">No shipping voucher</option>

                                @foreach ($shippingVouchers as $voucher)
                                    <option value="{{ $voucher->code }}"
                                        {{ old('shipping_voucher') === $voucher->code ? 'selected' : '' }}>

                                        {{ $voucher->name }}
                                        —
                                        @if ($voucher->discount_type === 'shipping_percent')
                                            {{ number_format($voucher->discount_value, 0) }}% OFF
                                        @elseif ($voucher->discount_type === 'shipping_fixed')
                                            Rp{{ number_format($voucher->discount_value, 0, ',', '.') }} OFF
                                        @elseif ($voucher->discount_type === 'free_shipping')
                                            FREE SHIPPING
                                        @else
                                            {{ $voucher->discount_type }}
                                        @endif

                                        @if ($voucher->store)
                                            · {{ $voucher->store->name }}
                                        @else
                                            · DEWISH Official
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @if ($shippingVouchers->isEmpty())
                                <small>You don't have any claimed shipping vouchers.</small>
                            @endif
                        </div>
                    </section>


                    {{-- NOTES --}}
                    <section class="checkout-section">
                        <h2>05. Order Notes</h2>
                        <textarea name="notes" rows="3" placeholder="Any special instructions for your order?">{{ old('notes') }}</textarea>
                    </section>

                    {{-- SELECTED CART ITEM IDS --}}
                    @foreach ($cart->items as $item)
                        <input type="hidden" name="cart_item_ids[]" value="{{ $item->id }}">
                    @endforeach

                    <button type="submit" class="primary-action" {{ $addresses->isEmpty() ? 'disabled' : '' }}>
                        Place order <span>→</span>
                    </button>
                </div>

                {{-- ORDER SUMMARY --}}
                <aside class="checkout-summary">
                    <span class="eyebrow">YOUR BEAUTY PICKS</span>
                    <h2>Order Summary</h2>

                    <div class="checkout-items">
                        @foreach ($itemsByStore as $storeItems)
                            @foreach ($storeItems as $item)
                                @php
                                    $product = $item->product;
                                    $variant = $item->variant;
                                    $price = $variant?->price ?? $product->price;
                                    $image = $product->image
                                        ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                                            ? $product->image
                                            : asset('storage/' . $product->image))
                                        : asset('images/placeholder.png');
                                @endphp

                                <div class="checkout-item">
                                    <img src="{{ $image }}" alt="{{ $product->name }}">

                                    <div>
                                        <strong>{{ $product->name }}</strong>

                                        @if ($variant)
                                            <small>{{ $variant->name }}</small>
                                        @endif

                                        <small>Qty: {{ $item->quantity }}</small>
                                        <strong>
                                            Rp{{ number_format($price * $item->quantity, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>

                    <p class="checkout-summary-note">
                        Shipping and voucher discounts will be calculated after you place your order.
                    </p>
                </aside>
            </form>
        @endif
    </main>

    @include('partials.footer')
@endsection
