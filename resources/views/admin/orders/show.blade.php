@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
    <div class="admin-orders-page">

        <div class="admin-orders-heading">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="admin-orders-back">
                    ← Back to Orders
                </a>

                <span class="admin-orders-eyebrow">ORDER DETAILS</span>
                <h1>{{ $order->order_number }}</h1>
                <p>Pesanan dibuat pada {{ $order->created_at?->format('d F Y, H:i') }}</p>
            </div>
        </div>

        <div class="admin-orders-detail-grid">

            <section class="admin-orders-panel">
                <div class="admin-orders-panel-heading">
                    <div>
                        <h2>Customer Information</h2>
                        <p>Informasi pembeli dan penerima pesanan.</p>
                    </div>
                </div>

                <div class="admin-orders-info">
                    <div>
                        <span>Customer</span>
                        <strong>{{ $order->user?->name ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Email</span>
                        <strong>{{ $order->user?->email ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Recipient</span>
                        <strong>{{ $order->recipient_name }}</strong>
                    </div>

                    <div>
                        <span>Phone</span>
                        <strong>{{ $order->recipient_phone }}</strong>
                    </div>

                    <div class="admin-orders-full">
                        <span>Shipping Address</span>
                        <strong>{{ $order->shipping_address }}</strong>
                    </div>

                    @if ($order->notes)
                        <div class="admin-orders-full">
                            <span>Customer Notes</span>
                            <strong>{{ $order->notes }}</strong>
                        </div>
                    @endif
                </div>
            </section>

            <section class="admin-orders-panel">
                <div class="admin-orders-panel-heading">
                    <div>
                        <h2>Transaction Summary</h2>
                        <p>Ringkasan pembayaran pesanan.</p>
                    </div>
                </div>

                <div class="admin-orders-info">
                    <div>
                        <span>Order Status</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', $order->order_status)) }}</strong>
                    </div>

                    <div>
                        <span>Payment Status</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</strong>
                    </div>

                    <div>
                        <span>Paid At</span>
                        <strong>{{ $order->paid_at?->format('d M Y, H:i') ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Completed At</span>
                        <strong>{{ $order->completed_at?->format('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                </div>

                <div class="admin-orders-total">
                    <div>
                        <span>Subtotal</span>
                        <strong>Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong>
                    </div>

                    <div>
                        <span>Shipping Cost</span>
                        <strong>Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</strong>
                    </div>

                    <div>
                        <span>Discount</span>
                        <strong>- Rp{{ number_format((float) $order->discount, 0, ',', '.') }}</strong>
                    </div>

                    <div class="admin-orders-grand-total">
                        <span>Total Payment</span>
                        <strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </section>

        </div>

        @foreach ($order->sellerOrders as $sellerOrder)
            <section class="admin-orders-panel admin-orders-seller-panel">

                <div class="admin-orders-panel-heading">
                    <div>
                        <span class="admin-orders-eyebrow">SELLER ORDER</span>
                        <h2>{{ $sellerOrder->store?->name ?? 'Store unavailable' }}</h2>
                        <p>{{ $sellerOrder->seller_order_number }}</p>
                    </div>

                    <span class="admin-orders-status status-{{ \Illuminate\Support\Str::slug($sellerOrder->status) }}">
                        {{ ucfirst(str_replace('_', ' ', $sellerOrder->status)) }}
                    </span>
                </div>

                <div class="admin-orders-shipping-info">
                    <div>
                        <span>Courier</span>
                        <strong>{{ $sellerOrder->shipping_courier ?: '-' }}</strong>
                    </div>

                    <div>
                        <span>Tracking Number</span>
                        <strong>{{ $sellerOrder->tracking_number ?: '-' }}</strong>
                    </div>

                    <div>
                        <span>Shipped At</span>
                        <strong>{{ $sellerOrder->shipped_at?->format('d M Y, H:i') ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Seller Order Completed</span>
                        <strong>{{ $sellerOrder->completed_at?->format('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                </div>

                {{-- PAYMENT INFORMATION --}}
                @if ($sellerOrder->payment)
                    <div class="admin-orders-payment-info">
                        <div class="admin-orders-panel-heading">
                            <div>
                                <h3>Payment Information</h3>
                                <p>Informasi pembayaran untuk transaksi toko ini.</p>
                            </div>
                        </div>

                        <div class="admin-orders-info">
                            <div>
                                <span>Payment Reference</span>
                                <strong>{{ $sellerOrder->payment->payment_reference ?: '-' }}</strong>
                            </div>

                            <div>
                                <span>Payment Method</span>
                                <strong>
                                    {{ data_get($sellerOrder->payment->payment_details_snapshot, 'label') ?:
                                        ucfirst(str_replace('_', ' ', $sellerOrder->payment->payment_method ?? '-')) }}
                                </strong>
                            </div>

                            <div>
                                <span>Provider</span>
                                <strong>{{ $sellerOrder->payment->provider ?: '-' }}</strong>
                            </div>

                            <div>
                                <span>Payment Status</span>
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $sellerOrder->payment->status)) }}
                                </strong>
                            </div>

                            <div>
                                <span>Payment Amount</span>
                                <strong>
                                    Rp{{ number_format((float) $sellerOrder->payment->amount, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div>
                                <span>Paid At</span>
                                <strong>{{ $sellerOrder->payment->paid_at?->format('d M Y, H:i') ?? '-' }}</strong>
                            </div>

                            <div>
                                <span>Payment Expires At</span>
                                <strong>{{ $sellerOrder->payment->expires_at?->format('d M Y, H:i') ?? '-' }}</strong>
                            </div>

                            <div>
                                <span>Transaction ID</span>
                                <strong>{{ $sellerOrder->payment->transaction_id ?: '-' }}</strong>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="admin-orders-items">
                    @foreach ($sellerOrder->items as $item)
                        <div class="admin-orders-item">

                            <div class="admin-orders-item-image">
                                @if ($item->product_image)
                                    @php
                                        $imageUrl = \Illuminate\Support\Str::startsWith($item->product_image, [
                                            'http://',
                                            'https://',
                                        ])
                                            ? $item->product_image
                                            : asset('storage/' . $item->product_image);
                                    @endphp

                                    <img src="{{ $imageUrl }}" alt="{{ $item->product_name }}">
                                @else
                                    <span>♡</span>
                                @endif
                            </div>

                            <div class="admin-orders-item-info">
                                <strong>{{ $item->product_name }}</strong>

                                @if ($item->variant_name)
                                    <small>{{ $item->variant_name }}</small>
                                @endif

                                <small>
                                    {{ $item->quantity }} ×
                                    Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                </small>
                            </div>

                            <strong class="admin-orders-item-subtotal">
                                Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                            </strong>

                        </div>
                    @endforeach
                </div>

                <div class="admin-orders-seller-total">
                    <span>Seller Order Total</span>
                    <strong>
                        Rp{{ number_format((float) $sellerOrder->total_amount, 0, ',', '.') }}
                    </strong>
                </div>

            </section>
        @endforeach

        <div class="admin-orders-readonly-note">
            <strong>Read-only monitoring</strong>
            <p>Halaman ini hanya digunakan untuk memantau transaksi. Perubahan status pesanan, pembatalan, dan proses refund
                tidak dilakukan melalui panel admin.</p>
        </div>

    </div>
@endsection
