@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/seller-orders.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">

    @php
        $order = $sellerOrder->order;
        $payment = $sellerOrder->payment;
    @endphp

    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <div class="seller-orders-page">

            <a href="{{ route('seller.orders.index') }}" class="seller-orders-back">
                ← Back to orders
            </a>

            <div class="seller-orders-heading">
                <span class="seller-orders-eyebrow">SELLER CENTER</span>
                <h1>Order Details</h1>
                <p>Prepare, pack, and ship your customer's order.</p>
            </div>

            @if (session('success'))
                <div class="seller-orders-alert">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="seller-orders-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- ORDER SUMMARY --}}
            <div class="seller-order-detail-card">
                <div class="seller-order-card-top">
                    <div>
                        <span class="seller-order-label">SELLER ORDER NUMBER</span>
                        <h3>{{ $sellerOrder->seller_order_number }}</h3>
                        <span>
                            Placed {{ $sellerOrder->created_at?->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <span class="seller-order-status status-{{ \Illuminate\Support\Str::slug($sellerOrder->status) }}">
                        {{ ucfirst(str_replace('_', ' ', $sellerOrder->status)) }}
                    </span>
                </div>

                @if ($payment)
                    <div class="seller-order-payment-status">
                        <span>Payment status</span>
                        <strong>
                            {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                        </strong>
                    </div>
                @endif

                <div class="seller-order-items">
                    @foreach ($sellerOrder->items as $item)
                        <div class="seller-order-item">
                            @if ($item->product_image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($item->product_image, ['http://', 'https://'])
                                    ? $item->product_image
                                    : asset('storage/' . $item->product_image) }}"
                                    alt="{{ $item->product_name }}">
                            @endif

                            <div>
                                <strong>{{ $item->product_name }}</strong>

                                @if ($item->variant_name)
                                    <span>Variant: {{ $item->variant_name }}</span>
                                @endif

                                <span>
                                    {{ $item->quantity }} ×
                                    Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <strong>
                                Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach
                </div>

                <div class="seller-order-total">
                    <span>Subtotal</span>
                    <strong>Rp{{ number_format((float) $sellerOrder->subtotal, 0, ',', '.') }}</strong>

                    <span>Shipping</span>
                    <strong>Rp{{ number_format((float) $sellerOrder->shipping_cost, 0, ',', '.') }}</strong>

                    <span>Total</span>
                    <strong>Rp{{ number_format((float) $sellerOrder->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            {{-- CUSTOMER DELIVERY INFORMATION --}}
            <div class="seller-order-detail-card seller-customer-address">
                <span class="seller-orders-eyebrow">DELIVERY DESTINATION</span>
                <h2>Customer & Shipping Address</h2>

                <div class="seller-customer-info-grid">
                    <div>
                        <span>Customer Account</span>
                        <strong>{{ $order?->user?->name ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Recipient Name</span>
                        <strong>{{ $order?->recipient_name ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Recipient Phone</span>
                        <strong>{{ $order?->recipient_phone ?? '-' }}</strong>
                    </div>

                    <div class="seller-customer-address-full">
                        <span>Complete Shipping Address</span>
                        <strong>{{ $order?->shipping_address ?? 'Address unavailable' }}</strong>
                    </div>

                    @if ($order?->notes)
                        <div class="seller-customer-address-full">
                            <span>Customer Notes</span>
                            <strong>{{ $order->notes }}</strong>
                        </div>
                    @endif
                </div>
            </div>

            {{-- SHIPPING MANAGEMENT --}}
            <div class="seller-order-detail-card seller-shipping-card">
                <span class="seller-orders-eyebrow">FULFILLMENT</span>
                <h2>Shipping Management</h2>

                @if ($sellerOrder->status === 'processing' || $sellerOrder->status === 'shipped')
                    <p>
                        Enter the courier and tracking number after preparing the package.
                    </p>

                    <form method="POST" action="{{ route('seller.orders.ship', $sellerOrder->id) }}"
                        class="seller-shipping-form">
                        @csrf
                        @method('PATCH')

                        <label for="shipping_courier">Shipping Courier</label>
                        <input type="text" id="shipping_courier" name="shipping_courier"
                            value="{{ old('shipping_courier', $sellerOrder->shipping_courier) }}"
                            placeholder="Example: JNE, J&T, SiCepat" maxlength="100" required>

                        <label for="tracking_number">Tracking Number / Resi</label>
                        <input type="text" id="tracking_number" name="tracking_number"
                            value="{{ old('tracking_number', $sellerOrder->tracking_number) }}"
                            placeholder="Enter the tracking number" maxlength="100" required>

                        <button type="submit">
                            {{ $sellerOrder->status === 'shipped' ? 'Update Shipping Information' : 'Save & Mark as Shipped' }}
                        </button>
                    </form>
                @elseif ($sellerOrder->status === 'pending')
                    <div class="seller-shipping-note">
                        This order is waiting for payment confirmation.
                        You can prepare the shipment after the payment has been approved.
                    </div>
                @else
                    <div class="seller-shipping-note">
                        Shipping updates are unavailable for this order status.
                    </div>
                @endif

                @if ($sellerOrder->tracking_number)
                    <div class="seller-shipping-current">
                        <h3>Shipping Information</h3>

                        <span>Courier</span>
                        <strong>{{ $sellerOrder->shipping_courier ?: '-' }}</strong>

                        <span>Tracking Number</span>
                        <strong>{{ $sellerOrder->tracking_number }}</strong>

                        <span>Shipped At</span>
                        <strong>{{ $sellerOrder->shipped_at?->format('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                @endif
            </div>

        </div>
    @endsection
