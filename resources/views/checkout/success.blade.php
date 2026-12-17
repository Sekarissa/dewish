
@extends('layouts.app')

@section('title', 'Order Successful — DEWISH')

@section('content')
    @include('partials.navbar')
    <link rel="stylesheet" href="{{ asset('css/checkout-success.css') }}">

    <main class="customer-page checkout-success-page">
        <div class="customer-heading">
            <span class="eyebrow">THANK YOU, BEAUTY BESTIE</span>
            <h1>Your order is <em>placed!</em></h1>
            <p>Your beauty favorites are one step closer to coming home.</p>
        </div>

        <section class="checkout-success-card">
            <div class="success-icon">♡</div>

            <h2>Order successfully created</h2>

            <p>Order number:</p>
            <strong>{{ $order->order_number }}</strong>

            @php
                $paymentLabels = [
                    'pending' => 'Menunggu Pembayaran',
                    'paid' => 'Pembayaran Berhasil',
                    'expired' => 'Pembayaran Kedaluwarsa',
                    'failed' => 'Pembayaran Gagal',
                    'refunded' => 'Pembayaran Dikembalikan',
                ];

                $orderLabels = [
                    'pending' => 'Menunggu Pembayaran',
                    'processing' => 'Sedang Diproses',
                    'shipped' => 'Sedang Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];

                $paymentStatus = strtolower($order->payment_status ?? 'pending');
                $orderStatus = strtolower($order->order_status ?? 'pending');
            @endphp

            <div class="success-order-details">
                <div>
                    <span>Order status</span>
                    <strong>
                        {{ $orderLabels[$orderStatus] ?? ucfirst(str_replace('_', ' ', $orderStatus)) }}
                    </strong>
                </div>

                <div>
                    <span>Payment status</span>
                    <strong>
                        {{ $paymentLabels[$paymentStatus] ?? ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                    </strong>
                </div>

                <div>
                    <span>Total payment</span>
                    <strong>
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            @if ($paymentStatus === 'pending')
                <div class="proof-waiting-notice">
                    Your payment is waiting to be completed.
                    Please complete your payment through Midtrans.
                </div>
            @elseif ($paymentStatus === 'paid')
                <div class="proof-approved-notice">
                    Your payment has been successfully verified automatically by Midtrans.
                </div>
            @elseif (in_array($paymentStatus, ['expired', 'failed']))
                <div class="proof-rejected-notice">
                    Your payment was not completed.
                    Please check your order details for the latest payment status.
                </div>
            @endif

            <div class="success-seller-orders">
                <h3>Orders by store</h3>

                @foreach ($order->sellerOrders as $sellerOrder)
                    <div class="success-seller-order">
                        <div>
                            <strong>{{ $sellerOrder->store->name }}</strong>
                            <small>{{ $sellerOrder->seller_order_number }}</small>
                        </div>

                        <div>
                            <strong>
                                Rp{{ number_format($sellerOrder->total_amount, 0, ',', '.') }}
                            </strong>
                            <small>
                                {{ ucfirst(str_replace('_', ' ', $sellerOrder->status)) }}
                            </small>
                        </div>
                    </div>

                    @if ($sellerOrder->payment)
                        @php
                            $payment = $sellerOrder->payment;
                            $sellerPaymentStatus = strtolower($payment->status ?? 'pending');
                        @endphp

                        <div class="success-payment-details">
                            <p>
                                Payment method:
                                <strong>Midtrans</strong>
                            </p>

                            <p>
                                Payment status:
                                <strong>
                                    {{ $paymentLabels[$sellerPaymentStatus] ?? ucfirst(str_replace('_', ' ', $sellerPaymentStatus)) }}
                                </strong>
                            </p>

                            @if ($sellerPaymentStatus === 'pending')
                                <div class="proof-waiting-notice">
                                    Waiting for payment confirmation from Midtrans.
                                </div>
                            @elseif ($sellerPaymentStatus === 'paid')
                                <div class="proof-approved-notice">
                                    Payment successfully verified.
                                </div>
                            @elseif (in_array($sellerPaymentStatus, ['expired', 'failed']))
                                <div class="proof-rejected-notice">
                                    This payment was not completed.
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            <a href="{{ route('shop') }}" class="primary-action">
                Continue shopping →
            </a>
        </section>
    </main>

    @include('partials.footer')
@endsection
