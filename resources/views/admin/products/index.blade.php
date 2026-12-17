@extends('layouts.admin')

@section('title', 'Product Management — DEWISH')
@section('page-title', 'Product Management')

@section('content')

    <p style="color: #927e83; font-size: 13px; margin-bottom: 28px;">
        Monitor and manage products listed by all DEWISH sellers.
    </p>

    @if (session('success'))
        <div class="admin-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="admin-alert error">
            {{ session('error') }}
        </div>
    @endif

    <section class="admin-panel">

        <div class="admin-panel-header">
            <h2>All Products</h2>

            <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filter">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                    style="padding: 10px 12px; border: 1px solid #e8dce0; border-radius: 7px; font-family: inherit; font-size: 12px; width: 170px;">

                <select name="category">
                    <option value="">All Categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                <button type="submit">Filter</button>
            </form>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Store</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Sold</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="admin-table-name">
                                    {{ $product->name }}
                                </div>
                                <div class="admin-table-muted">
                                    {{ $product->variants->pluck('name')->filter()->implode(', ') ?: 'No volume information' }}
                                </div>
                            </td>

                            <td>
                                {{ $product->store?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $product->category?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $product->brand?->name ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $product->stock }}
                            </td>

                            <td>
                                {{ $product->sold_count ?? 0 }}
                            </td>

                            <td>
                                <span class="admin-status {{ $product->status }}">
                                    {{ $product->status }}
                                </span>
                            </td>

                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle-status', $product) }}"
                                    onsubmit="return confirm('Change this product status?')">

                                    @csrf
                                    @method('PATCH')

                                    @if ($product->status === 'active')
                                        <button type="submit" class="admin-btn admin-btn-secondary">
                                            Deactivate
                                        </button>
                                    @else
                                        <button type="submit" class="admin-btn admin-btn-primary">
                                            Activate
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="admin-empty">
                                    No products found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">
            {{ $products->links() }}
        </div>

    </section>

@endsection
