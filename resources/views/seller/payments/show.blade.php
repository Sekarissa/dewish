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
            @php
                $latestProof = $payment->proofs->where('status', 'pending')->sortByDesc('submitted_at')->first();

                $details = $payment->payment_details_snapshot ?? [];
            @endphp

            <div class="dew-seller-payment-page">
                <div class="dew-payment-back">
                    <a href="{{ route('seller.payments.index') }}">← Back to payment verification</a>
                </div>

                <div class="dew-seller-payment-heading">
                    <div>
                        <span class="dew-payment-eyebrow">PAYMENT REVIEW</span>
                        <h1>Verify customer payment</h1>
                        <p>Check the payment information and submitted proof carefully.</p>
                    </div>

                    <span class="dew-payment-status status-{{ str_replace('_', '-', $payment->status) }}">
                        {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                    </span>
                </div>

                @if (session('success'))
                    <div class="dew-payment-alert success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="dew-payment-alert error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="dew-seller-payment-detail-grid">
                    <section class="dew-seller-payment-panel">
                        <span class="dew-payment-eyebrow">PAYMENT INFORMATION</span>
                        <h2>{{ $payment->payment_reference }}</h2>

                        <div class="dew-payment-information">
                            <div>
                                <span>Order number</span>
                                <strong>{{ $payment->order?->order_number }}</strong>
                            </div>

                            <div>
                                <span>Seller order</span>
                                <strong>{{ $payment->sellerOrder?->seller_order_number }}</strong>
                            </div>

                            <div>
                                <span>Customer</span>
                                <strong>{{ $payment->order?->user?->name }}</strong>
                            </div>

                            <div>
                                <span>Payment method</span>
                                <strong>{{ $payment->payment_method === 'qris' ? 'QRIS' : 'Bank Transfer' }}</strong>
                            </div>

                            <div>
                                <span>Store</span>
                                <strong>{{ $payment->sellerOrder?->store?->name }}</strong>
                            </div>

                            <div>
                                <span>Payment amount</span>
                                <strong>Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        <div class="dew-seller-payment-products">
                            <h3>Purchased products</h3>

                            @foreach ($payment->sellerOrder?->items ?? [] as $item)
                                <div class="dew-seller-payment-product">
                                    <span>{{ $item->product_name }}</span>
                                    <strong>{{ $item->quantity }} ×
                                        Rp{{ number_format((float) $item->price, 0, ',', '.') }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="dew-seller-payment-panel">
                        <span class="dew-payment-eyebrow">CUSTOMER'S PAYMENT PROOF</span>
                        <h2>Proof submissions</h2>

                        @forelse ($payment->proofs->sortByDesc('submitted_at') as $proof)
                            <div class="dew-seller-proof-item">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proof->image) }}"
                                    target="_blank" rel="noopener">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proof->image) }}"
                                        alt="Customer payment proof">
                                </a>

                                <div class="dew-seller-proof-meta">
                                    <strong>{{ ucfirst($proof->status) }}</strong>
                                    <small>{{ $proof->submitted_at?->format('d M Y, H:i') }}</small>

                                    @if ($proof->rejection_reason)
                                        <p>Reason: {{ $proof->rejection_reason }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="dew-payment-note">Customer has not submitted a proof yet.</p>
                        @endforelse

                        @if ($payment->status === 'waiting_verification' && $latestProof)
                            <div class="dew-seller-payment-actions">
                                <form action="{{ route('seller.payments.approve', $payment->id) }}" method="POST"
                                    onsubmit="return confirm('Approve this payment proof?')">
                                    @csrf
                                    <button type="submit" class="dew-payment-approve">
                                        Approve payment
                                    </button>
                                </form>

                                <form action="{{ route('seller.payments.reject', $payment->id) }}" method="POST"
                                    class="dew-payment-reject-form">
                                    @csrf

                                    <label for="rejection_reason">Reason for rejection</label>
                                    <textarea id="rejection_reason" name="rejection_reason" maxlength="1000" required
                                        placeholder="Explain why this payment proof cannot be approved..."></textarea>

                                    <button type="submit" class="dew-payment-reject"
                                        onclick="return confirm('Reject this payment proof?')">
                                        Reject proof
                                    </button>
                                </form>
                            </div>
                        @elseif ($payment->status === 'paid')
                            <div class="dew-payment-complete">
                                <strong>Payment approved</strong>
                                <p>This payment has already been verified.</p>
                            </div>
                        @elseif ($payment->status === 'rejected')
                            <div class="dew-rejection-note">
                                <strong>Latest proof rejected</strong>
                                <p>{{ $payment->failure_reason }}</p>
                                <small>Waiting for the customer to upload a new proof.</small>
                            </div>
                        @else
                            <p class="dew-payment-note">
                                No payment proof is currently waiting for verification.
                            </p>
                        @endif
                    </section>
                </div> {{-- dew-seller-payment-page --}}
        </main>
    </div> {{-- seller-dashboard --}}
@endsection
