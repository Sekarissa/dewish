@extends('layouts.admin')

@section('title', 'Voucher Management')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-vouchers.css') }}">
@endpush

@section('content')
    <div class="voucher-page">
        <div class="voucher-heading">
            <div>
                <span class="voucher-eyebrow">DEWISH OFFERS</span>
                <h1>Voucher Management</h1>
                <p>Manage product and shipping vouchers across DEWISH.</p>
            </div>
            <a href="{{ route('admin.vouchers.create') }}" class="voucher-primary">+ Create Voucher</a>
        </div>

        @if (session('success'))
            <div class="voucher-alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="voucher-alert error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.vouchers.index') }}" method="GET" class="voucher-filter">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search code, name, or store...">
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
            <a href="{{ route('admin.vouchers.index') }}">Reset</a>
        </form>

        <div class="voucher-table-wrap">
            <table class="voucher-table">
                <thead>
                    <tr>
                        <th>Voucher</th>
                        <th>Type</th>
                        <th>Created By</th>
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
                            <td>
                                <span class="voucher-type">{{ ucfirst($voucher->type) }}</span>
                                <small>{{ str_replace('_', ' ', $voucher->discount_type) }}</small>
                            </td>
                            <td>
                                {{ ucfirst($voucher->creator_role) }}
                                <small>{{ $voucher->store?->name ?? 'DEWISH Global' }}</small>
                            </td>
                            <td>
                                {{ $voucher->usage_count }}
                                <small>/ {{ $voucher->quota ?? 'Unlimited' }}</small>
                            </td>
                            <td>
                                <small>Start: {{ $voucher->starts_at?->format('d M Y H:i') ?? 'Anytime' }}</small>
                                <small>End: {{ $voucher->ends_at?->format('d M Y H:i') ?? 'No expiry' }}</small>
                            </td>
                            <td>
                                <span class="voucher-status {{ $voucher->is_active ? 'active' : 'inactive' }}">
                                    {{ $voucher->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="voucher-actions">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}">Edit</a>
                                    @if ($voucher->usages_count === 0)
                                        <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST"
                                            onsubmit="return confirm('Delete this voucher?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Delete</button>
                                        </form>
                                    @else
                                        <small class="voucher-locked">In use</small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="voucher-empty">No vouchers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="voucher-pagination">{{ $vouchers->links() }}</div>
    </div>
@endsection
