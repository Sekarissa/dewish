@extends('layouts.app')

@section('title', 'Payment — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="customer-page">
        <div class="customer-heading">
            <span class="eyebrow">SECURE CHECKOUT</span>
            <h1>Complete your <em>payment.</em></h1>
            <p>Your order is waiting for payment confirmation.</p>
        </div>

        <section class="checkout-section" style="max-width: 600px; margin: 0 auto;">
            <p>Order number</p>
            <h2>{{ $order->order_number }}</h2>

            <p>Total payment</p>
            <h2>
                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
            </h2>

            <button type="button" id="pay-button" class="primary-action" style="width: 100%;">
                Pay now →
            </button>

            <p style="margin-top: 16px; text-align: center;">
                Payments are securely processed by Midtrans.
            </p>
        </section>
    </main>

    @include('partials.footer')

    @php
        $snapUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    @endphp

    <script src="{{ $snapUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        const snapToken = @json($snapToken);
        const successUrl = @json(route('checkout.success', $order->order_number));

        function openMidtransPayment() {
            if (!window.snap) {
                alert('Payment system is not available. Please refresh the page.');
                return;
            }

            window.snap.pay(snapToken, {
                onSuccess: function() {
                    window.location.href = successUrl;
                },

                onPending: function() {
                    window.location.href = successUrl;
                },

                onError: function() {
                    alert('Payment could not be completed. Please try again.');
                },

                onClose: function() {
                    alert('Payment window closed. Your payment status is still pending.');
                }
            });
        }

        document.getElementById('pay-button').addEventListener(
            'click',
            openMidtransPayment
        );
    </script>

@endsection
