@extends('layouts.app')

@section('title', 'Payment Verification — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-payments.css') }}">
@endpush

@section('content')

    <div class="seller-dashboard">
        @include('seller.partials.navbar')
        <main class="seller-dashboard-content">
            <div class="dew-seller-payment-page">
                <div class="dew-seller-payment-heading">
                    <div>
                        <span class="dew-payment-eyebrow">SELLER CENTER</span>
                        <h1>Payment Verification</h1>
                        <p>Review customer payment proofs for {{ $store->name }}.</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="dew-payment-alert success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="dew-payment-alert error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="dew-payment-alert error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @php
                    $waitingCount = $payments->where('status', 'waiting_verification')->count();
                @endphp

                <div class="dew-seller-payment-summary">
                    <div>
                        <span>Awaiting verification</span>
                        <strong>{{ $waitingCount }}</strong>
                    </div>
                    <div>
                        <span>Total payments</span>
                        <strong>{{ $payments->count() }}</strong>
                    </div>
                </div>

                @forelse ($payments as $payment)
                    @php
                        $latestProof = $payment->proofs->sortByDesc('submitted_at')->first();
                    @endphp

                    <article class="dew-seller-payment-card">
                        <div class="dew-seller-payment-card-main">
                            <div>
                                <span class="dew-payment-eyebrow">PAYMENT REFERENCE</span>
                                <h2>{{ $payment->payment_reference }}</h2>
                                <p>Order: {{ $payment->order?->order_number }}</p>
                            </div>

                            <span class="dew-payment-status status-{{ str_replace('_', '-', $payment->status) }}">
                                {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                            </span>
                        </div>

                        <div class="dew-seller-payment-customer">
                            <div>
                                <small>Customer</small>
                                <strong>{{ $payment->order?->user?->name ?? 'Customer' }}</strong>
                            </div>

                            <div>
                                <small>Payment method</small>
                                <strong>{{ $payment->payment_method === 'qris' ? 'QRIS' : 'Bank Transfer' }}</strong>
                            </div>

                            <div>
                                <small>Amount</small>
                                <strong>Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</strong>
                            </div>

                            <div>
                                <small>Latest proof</small>
                                <strong>{{ $latestProof?->submitted_at?->format('d M Y, H:i') ?? 'Not submitted' }}</strong>
                            </div>
                        </div>

                        <div class="dew-seller-payment-card-footer">
                            <span>
                                {{ $payment->proofs->count() }} proof submission(s)
                            </span>

                            <a href="{{ route('seller.payments.show', $payment->id) }}" class="dew-payment-link">
                                Review payment →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="dew-payment-empty">
                        <span>♡</span>
                        <h2>No payments yet</h2>
                        <p>Customer payments for your store will appear here.</p>
                    </div>
                @endforelse
            </div> {{-- dew-seller-payment-page --}}
        </main>
    </div> {{-- seller-dashboard --}}
@endsection
