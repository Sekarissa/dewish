@extends('layouts.app')

@section('title', 'Payment Details — DEWISH')

@section('content')
    @include('partials.navbar')

    @php
        $details = $payment->payment_details_snapshot ?? [];
        $latestProof = $payment->proofs->sortByDesc('submitted_at')->first();

        $statusLabels = [
            'pending' => 'Waiting for payment',
            'waiting_verification' => 'Waiting for seller verification',
            'paid' => 'Payment approved',
            'rejected' => 'Payment rejected',
            'expired' => 'Payment expired',
            'failed' => 'Payment failed',
        ];
    @endphp

    <main class="customer-page dew-payment-page">
        <div class="dew-payment-back">
            <a href="{{ route('payment.customer.index') }}">← Back to my payments</a>
        </div>

        <div class="customer-heading">
            <span class="eyebrow">PAYMENT DETAILS</span>
            <h1>Complete your <em>payment.</em></h1>
            <p>Follow the payment instructions below and upload your proof.</p>
        </div>

        @if (session('success'))
            <div class="dew-payment-alert success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="dew-payment-alert error">
                <strong>Please check your submission:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="dew-payment-detail-layout">
            <section class="dew-payment-main-card">
                <div class="dew-payment-detail-heading">
                    <div>
                        <span class="dew-payment-eyebrow">PAYMENT REFERENCE</span>
                        <h2>{{ $payment->payment_reference }}</h2>
                    </div>

                    <span class="dew-payment-status status-{{ str_replace('_', '-', $payment->status) }}">
                        {{ $statusLabels[$payment->status] ?? ucfirst(str_replace('_', ' ', $payment->status)) }}
                    </span>
                </div>

                <div class="dew-payment-amount">
                    <small>Total to pay</small>
                    <strong>Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</strong>
                </div>

                <div class="dew-payment-information">
                    <div>
                        <span>Order number</span>
                        <strong>{{ $payment->order?->order_number }}</strong>
                    </div>

                    <div>
                        <span>Store</span>
                        <strong>{{ $payment->sellerOrder?->store?->name ?? 'DEWISH Store' }}</strong>
                    </div>

                    <div>
                        <span>Payment method</span>
                        <strong>
                            {{ $payment->payment_method === 'qris' ? 'QRIS' : 'Bank Transfer' }}
                        </strong>
                    </div>

                    @if ($payment->expires_at)
                        <div>
                            <span>Payment deadline</span>
                            <strong>{{ $payment->expires_at->format('d M Y, H:i') }}</strong>
                        </div>
                    @endif
                </div>

                <div class="dew-payment-instruction">
                    <span class="dew-payment-eyebrow">PAYMENT INSTRUCTIONS</span>
                    <h3>{{ $details['label'] ?? ($details['provider'] ?? 'Payment destination') }}</h3>

                    @if (($details['method_type'] ?? $payment->payment_method) === 'bank_transfer')
                        <div class="dew-bank-detail">
                            <span>Bank</span>
                            <strong>{{ $details['provider'] ?? '-' }}</strong>
                        </div>

                        <div class="dew-bank-detail">
                            <span>Account holder</span>
                            <strong>{{ $details['account_name'] ?? '-' }}</strong>
                        </div>

                        <div class="dew-bank-detail">
                            <span>Account number</span>
                            <strong>{{ $details['account_number'] ?? '-' }}</strong>
                        </div>

                        @if (!empty($details['account_number']))
                            <button type="button" class="dew-copy-button"
                                onclick="navigator.clipboard.writeText(@js($details['account_number'])).then(() => this.textContent = 'Copied!')">
                                Copy account number
                            </button>
                        @endif
                    @elseif (!empty($details['qr_image']))
                        <div class="dew-payment-qr">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($details['qr_image']) }}"
                                alt="Store QRIS">
                        </div>
                        <p class="dew-payment-note">
                            Scan this QRIS using your preferred payment application.
                        </p>
                    @else
                        <p class="dew-payment-note">
                            Payment destination information is unavailable. Please contact the store.
                        </p>
                    @endif
                </div>

                @if ($payment->failure_reason)
                    <div class="dew-rejection-note">
                        <strong>Payment needs attention</strong>
                        <p>{{ $payment->failure_reason }}</p>
                    </div>
                @endif

                @if ($payment->status === 'paid')
                    <div class="dew-payment-complete">
                        <span>♡</span>
                        <div>
                            <strong>Payment approved!</strong>
                            <p>Your payment has been verified by the seller.</p>
                        </div>
                    </div>
                @elseif (in_array($payment->status, ['pending', 'rejected'], true))
                    @if (!$payment->expires_at || !$payment->expires_at->isPast())
                        <div class="dew-proof-upload-section">
                            <span class="dew-payment-eyebrow">PAYMENT CONFIRMATION</span>
                            <h3>{{ $payment->status === 'rejected' ? 'Upload a new proof' : 'Upload payment proof' }}</h3>
                            <p>
                                Upload a clear screenshot or photo of your successful transfer.
                                Accepted formats: JPG, PNG, WEBP. Maximum 5 MB.
                            </p>

                            <form action="{{ route('payment.customer.proof.upload', $payment->payment_reference) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf

                                <label class="dew-proof-file">
                                    <span>Choose payment proof</span>
                                    <input type="file" name="proof_image" accept=".jpg,.jpeg,.png,.webp" required>
                                </label>

                                <button type="submit" class="dew-payment-submit">
                                    {{ $payment->status === 'rejected' ? 'Upload new proof' : 'Submit payment proof' }}
                                    →
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="dew-rejection-note">
                            <strong>Payment period expired</strong>
                            <p>This payment can no longer receive a proof upload.</p>
                        </div>
                    @endif
                @elseif ($payment->status === 'waiting_verification')
                    <div class="dew-payment-pending">
                        <strong>Your proof has been submitted.</strong>
                        <p>Please wait while the store verifies your payment.</p>
                    </div>
                @endif
            </section>

            <aside class="dew-payment-history-card">
                <span class="dew-payment-eyebrow">PAYMENT HISTORY</span>
                <h3>Submitted proofs</h3>

                @forelse ($payment->proofs->sortByDesc('submitted_at') as $proof)
                    <div class="dew-proof-history-item">
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proof->image) }}"
                            target="_blank" rel="noopener">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proof->image) }}"
                                alt="Payment proof">
                        </a>

                        <div>
                            <strong>{{ ucfirst($proof->status) }}</strong>
                            <small>{{ $proof->submitted_at?->format('d M Y, H:i') }}</small>

                            @if ($proof->rejection_reason)
                                <p>{{ $proof->rejection_reason }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="dew-payment-note">You haven't submitted a payment proof yet.</p>
                @endforelse
            </aside>
        </div>
    </main>

    @include('partials.footer')
@endsection
