@extends('layouts.app')

@section('title', 'My Payments — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="customer-page dew-payment-page">
        <div class="customer-heading">
            <span class="eyebrow">YOUR DEWISH CHECKOUT</span>
            <h1>My <em>payments.</em></h1>
            <p>Keep track of your payments and their verification status.</p>
        </div>

        @if (session('success'))
            <div class="dew-payment-alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="dew-payment-alert error">{{ session('error') }}</div>
        @endif

        @forelse ($orders as $order)
            <section class="dew-order-payment">
                <div class="dew-order-payment-heading">
                    <div>
                        <span class="dew-payment-eyebrow">ORDER NUMBER</span>
                        <h2>{{ $order->order_number }}</h2>
                        <small>{{ $order->created_at?->format('d M Y, H:i') }}</small>
                    </div>

                    <span class="dew-payment-status status-{{ str_replace('_', '-', $order->payment_status) }}">
                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                    </span>
                </div>

                <div class="dew-store-payment-list">
                    @foreach ($order->sellerOrders as $sellerOrder)
                        @php
                            $payment = $sellerOrder->payment;
                        @endphp

                        <article class="dew-store-payment">
                            <div class="dew-store-payment-info">
                                <span class="dew-payment-eyebrow">STORE</span>
                                <h3>{{ $sellerOrder->store?->name ?? 'DEWISH Store' }}</h3>
                                <p>{{ $sellerOrder->seller_order_number }}</p>
                            </div>

                            <div class="dew-store-payment-total">
                                <small>Payment total</small>
                                <strong>
                                    Rp{{ number_format((float) $sellerOrder->total_amount, 0, ',', '.') }}
                                </strong>
                            </div>

                            @if ($payment)
                                <div class="dew-store-payment-status">
                                    <span class="dew-payment-status status-{{ str_replace('_', '-', $payment->status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                                    </span>

                                    <a href="{{ route('payment.customer.show', $payment->payment_reference) }}"
                                        class="dew-payment-link">
                                        View payment →
                                    </a>
                                </div>
                            @else
                                <div class="dew-store-payment-status">
                                    <span class="dew-payment-status status-pending">Payment unavailable</span>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="dew-payment-empty">
                <span>♡</span>
                <h2>No payments yet</h2>
                <p>Your order payments will appear here after checkout.</p>
                <a href="{{ route('shop') }}">Explore beauty products →</a>
            </div>
        @endforelse
    </main>

    @include('partials.footer')
@endsection
