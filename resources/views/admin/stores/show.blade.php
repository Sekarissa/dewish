@extends('layouts.admin')

@section('title', $store->name . ' — Store Management')
@section('page-title', 'Store Details')

@section('content')

    @php
        $seller = $store->user;
        $profile = $seller?->sellerProfile;

        $avatar = $store->logo ?: $profile?->avatar ?: $seller?->avatar;

        $phone = $profile?->phone ?: $seller?->phone;
        $email = $profile?->contact_email ?: $seller?->email;
    @endphp

    @if (session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <section class="admin-store-profile">

        @if ($store->banner)
            <div class="admin-store-cover">
                <img src="{{ asset('storage/' . $store->banner) }}" alt="Store cover">
            </div>
        @else
            <div class="admin-store-cover admin-store-cover-empty"></div>
        @endif

        <div class="admin-store-profile-main">

            <div class="admin-store-profile-avatar">
                @if ($avatar)
                    <img src="{{ asset('storage/' . $avatar) }}" alt="{{ $store->name }}">
                @else
                    {{ strtoupper(substr($store->name, 0, 1)) }}
                @endif
            </div>

            <div class="admin-store-profile-info">
                <span class="store-type-label {{ $store->store_type === 'official' ? 'official' : 'reseller' }}">
                    {{ $store->store_type === 'official' ? 'OFFICIAL STORE' : 'RESELLER' }}
                </span>

                <h2>{{ $store->name }}</h2>

                <p>{{ $store->description ?: 'No store description provided.' }}</p>

                <span class="store-status {{ $store->status === 'active' ? 'active' : 'suspended' }}">
                    {{ ucfirst($store->status) }}
                </span>
            </div>

            <div class="admin-store-profile-actions">
                <a href="{{ route('store.show', $store->slug) }}" target="_blank" rel="noopener" class="admin-store-view">
                    Public Profile ↗
                </a>

                <form action="{{ route('admin.stores.toggle-status', $store) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to {{ $store->status === 'active' ? 'suspend' : 'reactivate' }} this store?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="{{ $store->status === 'active' ? 'admin-store-suspend' : 'admin-store-activate' }}">
                        {{ $store->status === 'active' ? 'Suspend Store' : 'Reactivate Store' }}
                    </button>
                </form>
            </div>

        </div>

    </section>

    <section class="admin-store-detail-grid">

        <div class="admin-store-detail-card">
            <span>Store Owner</span>
            <h3>{{ $profile?->full_name ?: $seller?->name ?: 'Unknown' }}</h3>
            <p>Seller account</p>
        </div>

        <div class="admin-store-detail-card">
            <span>Email Address</span>
            <h3>{{ $email ?: 'Not provided' }}</h3>
            @if ($email)
                <a href="mailto:{{ $email }}">Contact seller ↗</a>
            @endif
        </div>

        <div class="admin-store-detail-card">
            <span>Phone Number</span>
            <h3>{{ $phone ?: 'Not provided' }}</h3>
            @if ($phone)
                <a href="tel:{{ $phone }}">Call seller ↗</a>
            @endif
        </div>

        <div class="admin-store-detail-card">
            <span>Store Performance</span>
            <h3>{{ $store->products_count }} Products</h3>
            <p>{{ $store->seller_orders_count }} Orders</p>
        </div>

    </section>

    <section class="admin-store-products">

        <div class="admin-store-products-heading">
            <div>
                <h2>Store Products</h2>
                <p>Products listed by this seller.</p>
            </div>
            <span>{{ $products->total() }} Products</span>
        </div>

        <div class="admin-store-product-list">

            @forelse ($products as $product)
                <div class="admin-store-product-row">
                    <div>
                        <strong>{{ $product->name }}</strong>
                        <small>
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </small>
                    </div>

                    <span>{{ ucfirst($product->status ?? 'unknown') }}</span>
                </div>
            @empty
                <p class="admin-store-empty">This store has no products yet.</p>
            @endforelse

        </div>

        {{ $products->links() }}

    </section>

    <a href="{{ route('admin.stores.index') }}" class="admin-store-back">
        ← Back to Store Management
    </a>

@endsection
