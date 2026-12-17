@extends('layouts.app')

@section('title', 'My Products — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-products.css') }}">
@endpush

@section('content')

    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <div class="seller-products-page">

            <div class="seller-products-top">
                <div>
                    <span class="seller-products-eyebrow">SELLER CENTER</span>
                    <h1>My Products</h1>
                    <p>Manage all products in {{ $store->name }}.</p>
                </div>

                <a href="{{ route('seller.products.create') }}" class="sp-primary-btn">
                    + Add Product
                </a>
            </div>

            @if (session('success'))
                <div class="sp-alert sp-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="sp-alert sp-error">{{ session('error') }}</div>
            @endif

            <form action="{{ route('seller.products.index') }}" method="GET" class="sp-filter">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search your products...">

                <select name="status">
                    <option value="">All Products</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>

                <button type="submit">Search</button>
            </form>

            <div class="sp-table-wrap">
                <table class="sp-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>
                                    <div class="sp-product-cell">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                        @else
                                            <div class="sp-no-image">DW</div>
                                        @endif

                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <small>{{ $product->images->count() }} photos</small>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $product->category->name ?? 'Uncategorized' }}</td>

                                <td>
                                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $product->stock }}</td>

                                <td>
                                    <span class="sp-status {{ $product->status }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="sp-actions">
                                        <a href="{{ route('seller.products.edit', $product) }}">
                                            Edit
                                        </a>

                                        <form action="{{ route('seller.products.destroy', $product) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="sp-empty">
                                        <h3>No products yet</h3>
                                        <p>Start adding products to your store.</p>
                                        <a href="{{ route('seller.products.create') }}" class="sp-primary-btn">
                                            Add Your First Product
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sp-pagination">
                {{ $products->links() }}
            </div>

        </div>
    @endsection
