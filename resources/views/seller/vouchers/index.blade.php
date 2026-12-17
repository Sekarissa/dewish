@extends('layouts.app')

@section('title', 'My Vouchers — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-vouchers.css') }}">
@endpush

@section('content')
    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <div class="seller-vouchers-page">
            <div class="seller-vouchers-heading">
                <div>
                    <span>SELLER CENTER</span>
                    <h1>My Vouchers</h1>
                    <p>Manage discounts and shipping offers for {{ $store->name }}.</p>
                </div>
                <a href="{{ route('seller.vouchers.create') }}">+ Create Voucher</a>
            </div>

            @if (session('success'))
                <div class="sv-alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="sv-alert error">{{ session('error') }}</div>
            @endif

            <form action="{{ route('seller.vouchers.index') }}" method="GET" class="sv-filter">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search voucher...">
                <select name="type">
                    <option value="">All Types</option>
                    <option value="product" @selected(request('type') === 'product')>Product</option>
                    <option value="shipping" @selected(request('type') === 'shipping')>Shipping</option>
                </select>
                <select name="status">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                <button type="submit">Filter</button>
                <a href="{{ route('seller.vouchers.index') }}">Reset</a>
            </form>

            <div class="sv-table-wrap">
                <table class="sv-table">
                    <thead>
                        <tr>
                            <th>Voucher</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Usage</th>
                            <th>Period</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vouchers as $voucher)
                            <tr>
                                <td>
                                    <strong>{{ $voucher->code }}</strong>
                                    <small>{{ $voucher->name }}</small>
                                </td>
                                <td>{{ ucfirst($voucher->type) }}</td>
                                <td>
                                    @if ($voucher->discount_type === 'free_shipping')
                                        Free Shipping
                                    @elseif(str_contains($voucher->discount_type, 'percent'))
                                        {{ number_format((float) $voucher->discount_value, 0) }}%
                                    @else
                                        Rp{{ number_format((float) $voucher->discount_value, 0, ',', '.') }}
                                    @endif
                                    <small>Min.
                                        Rp{{ number_format((float) $voucher->minimum_purchase, 0, ',', '.') }}</small>
                                </td>
                                <td>{{ $voucher->usage_count }} / {{ $voucher->quota ?? '∞' }}</td>
                                <td>
                                    <small>{{ $voucher->starts_at?->format('d M Y H:i') ?? 'Anytime' }}</small>
                                    <small>Until {{ $voucher->ends_at?->format('d M Y H:i') ?? 'No expiry' }}</small>
                                </td>
                                <td>
                                    <span class="sv-status {{ $voucher->is_active ? 'active' : 'inactive' }}">
                                        {{ $voucher->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="sv-actions">
                                        <a href="{{ route('seller.vouchers.edit', $voucher) }}">Edit</a>
                                        @if ($voucher->usages_count === 0)
                                            <form action="{{ route('seller.vouchers.destroy', $voucher) }}" method="POST"
                                                onsubmit="return confirm('Delete this voucher?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Delete</button>
                                            </form>
                                        @else
                                            <small>In use</small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="sv-empty">
                                        <h3>No vouchers yet</h3>
                                        <p>Create your first product or shipping voucher.</p>
                                        <a href="{{ route('seller.vouchers.create') }}">Create Voucher</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sv-pagination">{{ $vouchers->links() }}</div>
        </div>
    </div>
@endsection
