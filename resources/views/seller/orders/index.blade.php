@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/seller-orders.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">

    <div class="seller-dashboard">
        @include('seller.partials.navbar')
        <div class="seller-orders-page">
            <div class="seller-orders-heading">
                <span class="seller-orders-eyebrow">SELLER CENTER</span>
                <h1>My Orders</h1>
                <p>Manage your store orders and shipping updates.</p>
            </div>

            @if (session('success'))
                <div class="seller-orders-alert">{{ session('success') }}</div>
            @endif

            <div class="seller-orders-list">
                @forelse ($sellerOrders as $sellerOrder)
                    <article class="seller-order-card">
                        <div class="seller-order-card-top">
                            <div>
                                <span class="seller-order-label">ORDER NUMBER</span>
                                <h3>{{ $sellerOrder->seller_order_number }}</h3>
                            </div>

                            <span class="seller-order-status status-{{ $sellerOrder->status }}">
                                {{ ucfirst(str_replace('_', ' ', $sellerOrder->status)) }}
                            </span>
                        </div>

                        <div class="seller-order-customer">
                            <span>Customer</span>
                            <strong>{{ $sellerOrder->order?->user?->name ?? 'Customer' }}</strong>
                            <span>{{ $sellerOrder->created_at?->format('d M Y, H:i') }}</span>
                        </div>

                        <div class="seller-order-items">
                            @foreach ($sellerOrder->items as $item)
                                <div class="seller-order-item">
                                    @if ($item->product_image)
                                        <img src="{{ \Illuminate\Support\Str::startsWith($item->product_image, ['http://', 'https://']) ? $item->product_image : asset('storage/' . $item->product_image) }}"
                                            alt="{{ $item->product_name }}">
                                    @endif

                                    <div>
                                        <strong>{{ $item->product_name }}</strong>
                                        @if ($item->variant_name)
                                            <span>{{ $item->variant_name }}</span>
                                        @endif
                                        <span>Qty: {{ $item->quantity }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="seller-order-card-bottom">
                            <div>
                                <span>Total</span>
                                <strong>Rp{{ number_format((float) $sellerOrder->total_amount, 0, ',', '.') }}</strong>
                            </div>

                            <a href="{{ route('seller.orders.show', $sellerOrder->id) }}">
                                View order →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="seller-orders-empty">
                        <span>♡</span>
                        <h3>No orders yet</h3>
                        <p>Your store orders will appear here.</p>
                    </div>
                @endforelse
            </div>

            <div class="seller-orders-pagination">
                {{ $sellerOrders->links() }}
            </div>
        </div>
    @endsection
