@extends('layouts.app')

@section('title', 'My Account — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
    @include('partials.navbar')

    <main class="customer-page account-page">
        <div class="customer-heading account-heading">
            <span class="eyebrow">YOUR LITTLE BEAUTY CORNER</span>
            <h1>My <em>account.</em></h1>
            <p>Everything about your DEWISH journey, all in one place.</p>
        </div>

        <div class="account-layout">

            <aside class="account-sidebar">
                <div class="account-user">
                    <div class="user-avatar">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile photo">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>

                    <div>
                        <strong>{{ $user->name }}</strong>
                        <small>{{ $user->email }}</small>
                    </div>
                </div>

                <span class="sidebar-label">MY ACCOUNT</span>

                <button class="account-tab active" data-panel="profile">My Profile</button>
                <button class="account-tab" data-panel="orders">My Orders</button>
                <button class="account-tab" data-panel="payments">My Payments</button>
                <button class="account-tab" data-panel="wishlist">Beauty Wishlist</button>
                <button class="account-tab" data-panel="reviews">My Reviews</button>
                <button class="account-tab" data-panel="addresses">My Addresses</button>
                <button class="account-tab" data-panel="shelf">My Beauty Shelf</button>
                <button class="account-tab" data-panel="vouchers">My Vouchers</button>

                <span class="sidebar-label">SELL WITH DEWISH</span>
                <button class="account-tab seller-tab" data-panel="seller">Become a Seller ↗</button>
            </aside>

            <div class="account-main">

                {{-- PROFILE --}}
                <section class="account-panel active" id="panel-profile">

                    @if (session('success'))
                        <div class="profile-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="profile-errors">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="profile-display">
                        <div class="profile-display-avatar">
                            @if ($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                            @else
                                <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            @endif
                        </div>

                        <div class="profile-display-info">
                            <h2>{{ $user->name }}</h2>
                            <p>{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="profile-details">
                        <div class="profile-detail-item">
                            <span>Full Name</span>
                            <strong>{{ $user->name ?: 'Not added yet' }}</strong>
                        </div>

                        <div class="profile-detail-item">
                            <span>Email Address</span>
                            <strong>{{ $user->email ?: 'Not added yet' }}</strong>
                        </div>

                        <div class="profile-detail-item">
                            <span>Phone Number</span>
                            <strong>{{ $user->phone ?: 'Not added yet' }}</strong>
                        </div>

                        <div class="profile-detail-item">
                            <span>Date of Birth</span>
                            <strong>
                                {{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('d F Y') : 'Not added yet' }}
                            </strong>
                        </div>
                    </div>

                    <div class="profile-display-actions">
                        <a href="{{ route('account.edit') }}" class="profile-edit-button">
                            Edit Profile
                        </a>
                    </div>
                </section>

                {{-- MY ORDERS --}}
                <section class="account-panel" id="panel-orders">
                    <span class="eyebrow">YOUR PURCHASES</span>
                    <h2>My Orders</h2>
                    <p class="panel-description">Keep track of your beauty deliveries.</p>

                    <div class="order-tabs">
                        <button class="order-filter active" data-order-filter="all">All</button>
                        <button class="order-filter" data-order-filter="pending">Pending</button>
                        <button class="order-filter" data-order-filter="processing">Processing</button>
                        <button class="order-filter" data-order-filter="shipped">Shipped</button>
                        <button class="order-filter" data-order-filter="completed">Completed</button>
                    </div>

                    <div class="account-orders-list">
                        @forelse ($orders as $order)
                            @foreach ($order->sellerOrders as $sellerOrder)
                                @php
                                    $payment = $sellerOrder->payment;
                                    $status = strtolower($sellerOrder->status ?? 'pending');

                                    $paymentExpired =
                                        $order->payment_status === 'expired' ||
                                        ($payment?->expires_at && $payment->expires_at->isPast());

                                    $isAwaitingPayment =
                                        $order->payment_status === 'pending' &&
                                        $payment?->status === 'pending' &&
                                        !$paymentExpired;

                                    if ($isAwaitingPayment) {
                                        $displayStatus = 'Menunggu Pembayaran';
                                    } elseif ($paymentExpired) {
                                        $displayStatus = 'Pembayaran Kedaluwarsa';
                                    } elseif ($order->payment_status === 'failed') {
                                        $displayStatus = 'Pembayaran Gagal';
                                    } else {
                                        $displayStatus = ucfirst(str_replace('_', ' ', $status));
                                    }

                                    $courierUrl = match (strtolower(trim($sellerOrder->shipping_courier ?? ''))) {
                                        'jne' => 'https://www.jne.co.id/',
                                        'j&t', 'jnt', 'j&t express' => 'https://jet.co.id/',
                                        'sicepat', 'si cepat' => 'https://www.sicepat.com/',
                                        'anteraja' => 'https://anteraja.id/',
                                        'pos indonesia', 'pos' => 'https://www.posindonesia.co.id/',
                                        'tiki' => 'https://tiki.id/',
                                        'ninja xpress', 'ninja' => 'https://www.ninjaxpress.co/',
                                        'spx', 'spx express' => 'https://spx.co.id/',
                                        'id express', 'idexpress' => 'https://idexpress.com/',
                                        default => null,
                                    };
                                @endphp

                                <article class="account-order-card" data-order-status="{{ $status }}">
                                    <div class="account-order-header">
                                        <div>
                                            <span class="order-card-label">ORDER NUMBER</span>
                                            <strong>{{ $sellerOrder->seller_order_number }}</strong>
                                        </div>

                                        <span class="account-order-status status-{{ $status }}">
                                            {{ $displayStatus }}
                                        </span>
                                    </div>

                                    @if ($loop->first && $isAwaitingPayment)
                                        <div class="account-order-waiting">
                                            <p>
                                                Pesanan lo menunggu pembayaran.

                                                @if ($payment?->expires_at)
                                                    Batas pembayaran:
                                                    <strong>{{ $payment->expires_at->format('d M Y, H:i') }}</strong>
                                                @endif
                                            </p>

                                            <a href="{{ route('checkout.resume-payment', $order->order_number) }}"
                                                class="primary-action">
                                                Bayar Sekarang →
                                            </a>

                                            <form action="{{ route('checkout.sync-payment', $order->order_number) }}"
                                                method="POST">
                                                @csrf

                                                <button type="submit" class="primary-action">
                                                    Cek Status Pembayaran
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($loop->first && $paymentExpired)
                                        <div class="account-order-waiting">
                                            Masa pembayaran sudah berakhir. Silakan buat pesanan baru jika masih ingin
                                            membeli produk ini.
                                        </div>
                                    @endif

                                    <div class="account-order-store">
                                        <span>Store</span>
                                        <strong>{{ $sellerOrder->store?->name ?? 'DEWISH Store' }}</strong>
                                        <span>{{ $sellerOrder->created_at?->format('d M Y') }}</span>
                                    </div>

                                    <div class="account-order-products">
                                        @foreach ($sellerOrder->items as $item)
                                            <div class="account-order-product">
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

                                    <div class="account-order-total">
                                        <span>Total</span>
                                        <strong>
                                            Rp{{ number_format((float) $sellerOrder->total_amount, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    @if ($sellerOrder->tracking_number)
                                        <div class="account-order-tracking">
                                            <span class="order-card-label">SHIPPING INFORMATION</span>

                                            <div>
                                                <span>Courier</span>
                                                <strong>{{ $sellerOrder->shipping_courier }}</strong>
                                            </div>

                                            <div>
                                                <span>Tracking number</span>
                                                <strong>{{ $sellerOrder->tracking_number }}</strong>
                                            </div>

                                            @if ($sellerOrder->shipped_at)
                                                <div>
                                                    <span>Shipped at</span>
                                                    <strong>{{ $sellerOrder->shipped_at->format('d M Y, H:i') }}</strong>
                                                </div>
                                            @endif

                                            <div class="account-tracking-actions">
                                                <button type="button" class="copy-tracking-number"
                                                    data-tracking-number="{{ $sellerOrder->tracking_number }}">
                                                    Copy Resi
                                                </button>

                                                @if ($courierUrl)
                                                    <a href="{{ $courierUrl }}" target="_blank"
                                                        rel="noopener noreferrer">
                                                        Open Courier Website ↗
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        @if ($status === 'shipped')
                                            <div class="account-order-received">
                                                <p>Have you received your order?</p>

                                                <form action="{{ route('orders.confirm-received', $sellerOrder->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you have received this order?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit">
                                                        Order Received ♡
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif ($status === 'completed')
                                            <div class="account-order-completed">
                                                <span>♡</span>
                                                Order completed. Thank you for shopping with DEWISH!
                                            </div>
                                        @endif
                                    @elseif ($status === 'processing')
                                        <div class="account-order-waiting">
                                            Your order is being prepared. Tracking information will appear here once
                                            shipped.
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        @empty
                            <div class="account-empty">
                                <span>♡</span>
                                <h3>No orders yet.</h3>
                                <p>Your next beauty haul will show up here.</p>
                                <a href="{{ route('shop') }}">Start shopping →</a>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- MY PAYMENTS --}}
                <section class="account-panel" id="panel-payments">
                    <span class="eyebrow">YOUR TRANSACTIONS</span>
                    <h2>My Payments</h2>
                    <p class="panel-description">
                        Track your Midtrans payment transactions.
                    </p>

                    @if (session('payment_success'))
                        <div class="profile-success">
                            {{ session('payment_success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="payment-profile-error">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @forelse ($orders as $order)
                        @php
                            $firstPayment = $order->sellerOrders->first()?->payment;

                            $paymentExpired =
                                $order->payment_status === 'expired' ||
                                ($firstPayment?->expires_at && $firstPayment->expires_at->isPast());

                            $isAwaitingPayment =
                                $order->payment_status === 'pending' &&
                                $firstPayment?->status === 'pending' &&
                                !$paymentExpired;

                            $orderPaymentLabel = match (true) {
                                $order->payment_status === 'paid' => 'Pembayaran Berhasil',
                                $paymentExpired => 'Pembayaran Kedaluwarsa',
                                $order->payment_status === 'failed' => 'Pembayaran Gagal',
                                $order->payment_status === 'refunded' => 'Dana Dikembalikan',
                                default => 'Menunggu Pembayaran',
                            };
                        @endphp

                        <article class="account-payment-order">
                            <div class="account-payment-order-heading">
                                <div>
                                    <span>ORDER NUMBER</span>
                                    <h3>{{ $order->order_number }}</h3>
                                    <small>{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </div>

                                <span
                                    class="account-payment-badge
                                    {{ $order->payment_status === 'paid' ? 'paid' : ($paymentExpired || $order->payment_status === 'failed' ? 'rejected' : 'pending') }}">
                                    {{ $orderPaymentLabel }}
                                </span>
                            </div>

                            @if ($isAwaitingPayment)
                                <div class="account-order-waiting">
                                    <p>
                                        Selesaikan pembayaran sebelum batas waktu

                                        @if ($firstPayment?->expires_at)
                                            <strong>{{ $firstPayment->expires_at->format('d M Y, H:i') }}</strong>
                                        @endif
                                    </p>

                                    <a href="{{ route('checkout.resume-payment', $order->order_number) }}"
                                        class="primary-action">
                                        Bayar Sekarang →
                                    </a>
                                    <form action="{{ route('checkout.sync-payment', $order->order_number) }}"
                                        method="POST">
                                        @csrf

                                        <button type="submit" class="primary-action">
                                            Cek Status Pembayaran
                                        </button>
                                    </form>
                                </div>
                            @elseif ($paymentExpired)
                                <div class="account-payment-rejection">
                                    Payment period has expired. This transaction can no longer be paid.
                                </div>
                            @endif

                            @foreach ($order->sellerOrders as $sellerOrder)
                                @php
                                    $payment = $sellerOrder->payment;

                                    $paymentLabel = match ($payment?->status) {
                                        'paid' => 'Pembayaran Berhasil',
                                        'expired' => 'Pembayaran Kedaluwarsa',
                                        'failed', 'deny', 'cancel' => 'Pembayaran Gagal',
                                        'refunded' => 'Dana Dikembalikan',
                                        default => $paymentExpired ? 'Pembayaran Kedaluwarsa' : 'Menunggu Pembayaran',
                                    };
                                @endphp

                                <div class="account-payment-store">
                                    <div class="account-payment-store-info">
                                        <div>
                                            <span>STORE</span>
                                            <strong>{{ $sellerOrder->store?->name ?? 'DEWISH Store' }}</strong>
                                        </div>

                                        <div>
                                            <span>PAYMENT TOTAL</span>
                                            <strong>
                                                Rp{{ number_format((float) $sellerOrder->total_amount, 0, ',', '.') }}
                                            </strong>
                                        </div>
                                    </div>

                                    @if ($payment)
                                        <div class="account-payment-actions">
                                            <span
                                                class="account-payment-badge
                                                {{ $payment->status === 'paid' ? 'paid' : ($paymentExpired || in_array($payment->status, ['failed', 'expired', 'deny', 'cancel'], true) ? 'rejected' : 'pending') }}">
                                                {{ $paymentLabel }}
                                            </span>

                                            <details class="account-payment-details">
                                                <summary>View payment details</summary>

                                                <div class="account-payment-detail-content">
                                                    <div class="account-payment-detail-row">
                                                        <span>Payment reference</span>
                                                        <strong>{{ $payment->payment_reference }}</strong>
                                                    </div>

                                                    <div class="account-payment-detail-row">
                                                        <span>Payment method</span>
                                                        <strong>Midtrans</strong>
                                                    </div>

                                                    <div class="account-payment-detail-row">
                                                        <span>Amount</span>
                                                        <strong>
                                                            Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                                                        </strong>
                                                    </div>

                                                    @if ($payment->transaction_id)
                                                        <div class="account-payment-detail-row">
                                                            <span>Transaction ID</span>
                                                            <strong>{{ $payment->transaction_id }}</strong>
                                                        </div>
                                                    @endif

                                                    @if ($payment->expires_at && $payment->status !== 'paid')
                                                        <div class="account-payment-detail-row">
                                                            <span>Payment deadline</span>
                                                            <strong>{{ $payment->expires_at->format('d M Y, H:i') }}</strong>
                                                        </div>
                                                    @endif

                                                    @if ($payment->status === 'paid')
                                                        <div class="account-payment-approved">
                                                            Payment successfully confirmed by Midtrans ♡
                                                        </div>
                                                    @elseif ($payment->failure_reason)
                                                        <div class="account-payment-rejection">
                                                            <strong>Payment information</strong>
                                                            <p>{{ $payment->failure_reason }}</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </details>
                                        </div>
                                    @else
                                        <span class="account-payment-badge pending">
                                            Payment unavailable
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </article>
                    @empty
                        <div class="account-empty">
                            <span>♡</span>
                            <h3>No payments yet.</h3>
                            <p>Your payment transactions will appear here after checkout.</p>
                            <a href="{{ route('shop') }}">Start shopping →</a>
                        </div>
                    @endforelse
                </section>

                {{-- WISHLIST --}}
                <section class="account-panel" id="panel-wishlist">
                    <span class="eyebrow">SAVED WITH LOVE</span>
                    <h2>Beauty Wishlist</h2>
                    <p class="panel-description">All the products you've fallen for.</p>
                    <div id="accountWishlist" class="account-product-grid"></div>
                </section>

                {{-- REVIEWS --}}
                <section class="account-panel" id="panel-reviews">
                    <span class="eyebrow">YOUR THOUGHTS MATTER</span>
                    <h2>My Reviews</h2>
                    <p class="panel-description">Your product reviews and beauty recommendations.</p>

                    <div class="account-empty">
                        <span>✳</span>
                        <h3>No reviews yet.</h3>
                        <p>Once you've purchased something, you can share your experience here.</p>
                    </div>
                </section>

                {{-- ADDRESSES --}}
                <section class="account-panel" id="panel-addresses">
                    <span class="eyebrow">DELIVERY DETAILS</span>
                    <h2>My Addresses</h2>
                    <p class="panel-description">Manage your saved shipping addresses.</p>

                    <div id="savedAddresses" class="saved-addresses"></div>

                    <button type="button" id="addAddressBtn" class="primary-action">
                        + Add New Address
                    </button>

                    <form id="addressForm" class="account-form address-form" hidden>
                        <input type="hidden" id="addressId">

                        <h3 id="addressFormTitle">Add New Address</h3>

                        <label>Address label
                            <input type="text" id="addressLabel" placeholder="Home, Office, Boarding House" required>
                        </label>

                        <label>Recipient name
                            <input type="text" id="addressRecipient" placeholder="Full name" required>
                        </label>

                        <label>Phone number
                            <input type="tel" id="addressPhone" placeholder="08xxxxxxxxxx" required>
                        </label>

                        <label>Province
                            <input type="text" id="addressProvince" placeholder="Province" required>
                        </label>

                        <label>City / Regency
                            <input type="text" id="addressCity" placeholder="City" required>
                        </label>

                        <label>District
                            <input type="text" id="addressDistrict" placeholder="District" required>
                        </label>

                        <label>Postal code
                            <input type="text" id="addressPostal" placeholder="Postal code" required>
                        </label>

                        <label>Full address
                            <textarea id="addressDetail" placeholder="Street, building, house number..." required></textarea>
                        </label>

                        <label class="address-default-option">
                            <input type="checkbox" id="addressDefault">
                            Set as default address
                        </label>

                        <div class="address-form-actions">
                            <button type="button" id="cancelAddressBtn" class="address-cancel-btn">
                                Cancel
                            </button>

                            <button type="submit" class="primary-action">
                                Save Address →
                            </button>
                        </div>
                    </form>
                </section>

                {{-- VOUCHERS --}}
                <section class="account-panel" id="panel-vouchers">
                    <span class="eyebrow">A LITTLE SOMETHING FOR YOU</span>
                    <h2>My Vouchers</h2>
                    <p class="panel-description">
                        Your claimed discounts, ready for your next beauty haul.
                    </p>

                    <div class="voucher-grid">
                        @forelse ($voucherClaims as $claim)
                            @php
                                $voucher = $claim->voucher;

                                $isUsed = $voucher->usages->isNotEmpty();
                                $isExpired = $voucher->ends_at && now()->greaterThan($voucher->ends_at);
                                $isUnavailable =
                                    !$voucher->is_active ||
                                    ($voucher->quota !== null && $voucher->usage_count >= $voucher->quota);

                                if ($isUsed) {
                                    $voucherStatus = 'Used';
                                } elseif ($isExpired) {
                                    $voucherStatus = 'Expired';
                                } elseif ($isUnavailable) {
                                    $voucherStatus = 'Unavailable';
                                } else {
                                    $voucherStatus = 'Ready to use';
                                }

                                $discountLabel = match ($voucher->discount_type) {
                                    'percent', 'shipping_percent' => rtrim(
                                        rtrim(number_format((float) $voucher->discount_value, 2), '0'),
                                        '.',
                                    ) . '% OFF',

                                    'fixed', 'shipping_fixed' => 'Rp' .
                                        number_format((float) $voucher->discount_value, 0, ',', '.') .
                                        ' OFF',

                                    'free_shipping' => 'FREE SHIPPING',

                                    default => 'SPECIAL OFFER',
                                };
                            @endphp

                            <article class="voucher-card">
                                <div class="voucher-discount">
                                    {{ $discountLabel }}
                                </div>

                                <div>
                                    <strong>{{ $voucher->name }}</strong>

                                    <p>{{ $voucher->description ?: 'Enjoy your special DEWISH discount.' }}</p>

                                    <small>Code: {{ $voucher->code }}</small>

                                    <small>
                                        Minimum purchase:
                                        Rp{{ number_format((float) $voucher->minimum_purchase, 0, ',', '.') }}
                                    </small>

                                    @if ($voucher->ends_at)
                                        <small>
                                            Valid until {{ $voucher->ends_at->format('d M Y') }}
                                        </small>
                                    @endif

                                    @if ($voucher->store)
                                        <small>
                                            From:
                                            <a href="{{ route('store.show', $voucher->store->slug) }}">
                                                {{ $voucher->store->name }} ↗
                                            </a>
                                        </small>
                                    @else
                                        <small>DEWISH Official Voucher</small>
                                    @endif

                                    <small>
                                        Claimed {{ $claim->claimed_at?->format('d M Y') }}
                                    </small>
                                </div>

                                <div class="voucher-card-actions">
                                    <span class="voucher-status">
                                        {{ $voucherStatus }}
                                    </span>

                                    <button type="button" class="copy-voucher" data-code="{{ $voucher->code }}"
                                        {{ $voucherStatus !== 'Ready to use' ? 'disabled' : '' }}>
                                        Copy code
                                    </button>
                                </div>
                            </article>
                        @empty
                            <div class="account-empty">
                                <span>♡</span>
                                <h3>No vouchers claimed yet.</h3>
                                <p>Find your favorite discounts on our Deals page.</p>
                                <a href="{{ route('deals') }}">Explore Deals →</a>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- BEAUTY SHELF --}}
                <section class="account-panel" id="panel-shelf">
                    <span class="eyebrow">YOUR BEAUTY COLLECTION</span>
                    <h2>My Beauty Shelf</h2>
                    <p class="panel-description">A personal shelf for the products you love.</p>

                    <div id="beautyShelf" class="account-product-grid"></div>
                </section>

                {{-- SELLER --}}
                <section class="account-panel" id="panel-seller">
                    <span class="eyebrow">GOT SOMETHING BEAUTIFUL?</span>
                    <h2>Become a Seller</h2>
                    <p class="panel-description">Bring your beauty business to the DEWISH community.</p>

                    <div class="account-form">
                        <p>
                            Ready to bring your beauty business to DEWISH?
                            Submit your seller application for admin review.
                        </p>

                        <a href="{{ route('seller.apply') }}" class="primary-action">
                            Apply as a Seller →
                        </a>
                    </div>
                </section>

            </div>
        </div>
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener("click", async function(event) {
            const button = event.target.closest(".copy-tracking-number");
            if (!button) return;

            const trackingNumber = button.dataset.trackingNumber;

            try {
                await navigator.clipboard.writeText(trackingNumber);
                button.textContent = "Copied!";

                setTimeout(() => {
                    button.textContent = "Copy Resi";
                }, 1800);
            } catch (error) {
                alert("Unable to copy tracking number.");
            }
        });
    </script>
@endsection
