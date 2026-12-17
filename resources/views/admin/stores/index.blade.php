@extends('layouts.admin')

@section('title', 'Store Management — DEWISH')
@section('page-title', 'Store Management')

@section('content')

    <section class="store-admin-heading">
        <div>
            <h2>All Stores</h2>
            <p>Manage and monitor every store registered on DEWISH.</p>
        </div>

        <div class="store-admin-total">
            {{ $stores->total() }} <span>Stores</span>
        </div>
    </section>

    @if (session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="admin-alert-error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.stores.index') }}" method="GET" class="store-filter-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search store or seller...">

        <select name="type">
            <option value="">All Store Types</option>
            <option value="official" @selected(request('type') === 'official')>Official Store</option>
            <option value="reseller" @selected(request('type') === 'reseller')>Reseller</option>
        </select>

        <select name="status">
            <option value="">All Statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
        </select>

        <button type="submit">Apply Filter</button>

        <a href="{{ route('admin.stores.index') }}">Reset</a>
    </form>

    <div class="admin-store-list">

        @forelse ($stores as $store)
            @php
                $seller = $store->user;
                $profile = $seller?->sellerProfile;

                $avatar = $store->logo ?: $profile?->avatar ?: $seller?->avatar;
            @endphp

            <article class="admin-store-card">

                <div class="admin-store-identity">

                    <div class="admin-store-avatar">
                        @if ($avatar)
                            <img src="{{ asset('storage/' . $avatar) }}" alt="{{ $store->name }}">
                        @else
                            {{ strtoupper(substr($store->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="admin-store-name">
                        <h3>{{ $store->name }}</h3>

                        <span class="store-type-label {{ $store->store_type === 'official' ? 'official' : 'reseller' }}">
                            {{ $store->store_type === 'official' ? 'OFFICIAL STORE' : 'RESELLER' }}
                        </span>

                        <p>
                            Seller:
                            {{ $profile?->full_name ?: $seller?->name ?: 'Unknown' }}
                        </p>

                        <small>{{ $seller?->email }}</small>
                    </div>

                </div>

                <div class="admin-store-information">
                    <div>
                        <span>Products</span>
                        <strong>{{ $store->products_count }}</strong>
                    </div>

                    <div>
                        <span>Orders</span>
                        <strong>{{ $store->seller_orders_count }}</strong>
                    </div>

                    <div>
                        <span>Status</span>
                        <strong class="store-status {{ $store->status === 'active' ? 'active' : 'suspended' }}">
                            {{ ucfirst($store->status) }}
                        </strong>
                    </div>
                </div>

                <div class="admin-store-actions">
                    <a href="{{ route('admin.stores.show', $store) }}" class="admin-store-view">
                        View Profile ↗
                    </a>
                </div>

            </article>
        @empty
            <div class="admin-store-empty">
                <h3>No stores found</h3>
                <p>Try changing your search or filter.</p>
            </div>
        @endforelse

    </div>

    <div class="admin-store-pagination">
        {{ $stores->links() }}
    </div>

@endsection
