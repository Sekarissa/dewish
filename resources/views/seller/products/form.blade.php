
@extends('layouts.app')

@section('title', isset($product) ? 'Edit Product — DEWISH' : 'Add Product — DEWISH')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/seller-products.css') }}">
@endpush

@section('content')
@php
    $isEdit = isset($product);

    $variantRows = old(
        'variants',
        $isEdit
            ? $product->variants->where('is_active', true)->values()->all()
            : [['name' => '', 'sku' => '', 'price' => '', 'stock' => '']]
    );
@endphp

<div class="seller-products-page">

    <div class="seller-products-top">
        <div>
            <span class="seller-products-eyebrow">SELLER CENTER / MY PRODUCTS</span>
            <h1>{{ $isEdit ? 'Edit Product' : 'Add New Product' }}</h1>
            <p>Make your product ready for your beauty besties.</p>
        </div>

        <a href="{{ route('seller.products.index') }}" class="sp-back-btn">
            Back to Products
        </a>
    </div>

    @if($errors->any())
        <div class="sp-alert sp-error">
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $isEdit ? route('seller.products.update', $product) : route('seller.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="sp-form"
    >
        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        <section class="sp-form-section">
            <h2>Basic Information</h2>

            <div class="sp-field">
                <label for="name">Product Name</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name ?? '') }}"
                    placeholder="e.g. Hydrating Glow Serum"
                    required
                >
            </div>

            <div class="sp-field">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sp-field">
                <label for="description">Product Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    placeholder="Describe your product, ingredients, benefits, and BPOM number..."
                    required
                >{{ old('description', $product->description ?? '') }}</textarea>
                <small>Include the BPOM number in the description when applicable.</small>
            </div>
        </section>

        <section class="sp-form-section">
            <h2>Product Photos</h2>
            <p class="sp-help">Upload 1–5 photos. JPG, PNG, or WEBP. Maximum 2 MB per photo.</p>

            @if($isEdit && $product->images->count())
                <div class="sp-current-images">
                    @foreach($product->images as $image)
                        <img
                            src="{{ asset('storage/' . $image->image) }}"
                            alt="Product photo"
                        >
                    @endforeach
                </div>
                <p class="sp-help">Uploading new photos will replace the current photos.</p>
            @elseif($isEdit && $product->image)
                <div class="sp-current-images">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product photo">
                </div>
                <p class="sp-help">Uploading new photos will replace the current photo.</p>
            @endif

            <div class="sp-field">
                <label for="images">Choose Product Photos</label>
                <input
                    id="images"
                    type="file"
                    name="images[]"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    {{ $isEdit ? '' : 'required' }}
                >
                <small id="sp-image-count">Maximum 5 photos.</small>
            </div>
        </section>

        <section class="sp-form-section">
            <h2>Pricing & Inventory</h2>

            <div class="sp-form-grid">
                <div class="sp-field">
                    <label for="price">Selling Price (Rp)</label>
                    <input
                        id="price"
                        type="number"
                        name="price"
                        min="0"
                        step="100"
                        value="{{ old('price', $product->price ?? '') }}"
                        required
                    >
                </div>

                <div class="sp-field">
                    <label for="old_price">Original Price (Rp)</label>
                    <input
                        id="old_price"
                        type="number"
                        name="old_price"
                        min="0"
                        step="100"
                        value="{{ old('old_price', $product->old_price ?? '') }}"
                        placeholder="Optional"
                    >
                </div>

                <div class="sp-field">
                    <label for="stock">Available Stock</label>
                    <input
                        id="stock"
                        type="number"
                        name="stock"
                        min="0"
                        value="{{ old('stock', $product->stock ?? 0) }}"
                        required
                    >
                </div>

                <div class="sp-field">
                    <label for="status">Product Status</label>
                    <select id="status" name="status" required>
                        <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>
                            Active
                        </option>
                        <option value="draft" @selected(old('status', $product->status ?? '') === 'draft')>
                            Draft
                        </option>
                    </select>
                </div>
            </div>
        </section>

        <section class="sp-form-section">
            <div class="sp-section-heading">
                <div>
                    <h2>Product Variants</h2>
                    <p class="sp-help">Optional. Add options such as shades, sizes, or package types.</p>
                </div>

                <button type="button" class="sp-add-variant" id="sp-add-variant">
                    + Add Variant
                </button>
            </div>

            <div id="sp-variants">
                @foreach($variantRows as $index => $variant)
                    <div class="sp-variant-row">
                        <input
                            type="hidden"
                            name="variants[{{ $index }}][id]"
                            value="{{ data_get($variant, 'id', '') }}"
                        >

                        <div class="sp-field">
                            <label>Variant Name</label>
                            <input
                                type="text"
                                name="variants[{{ $index }}][name]"
                                value="{{ data_get($variant, 'name', '') }}"
                                placeholder="e.g. Shade 01"
                            >
                        </div>

                        <div class="sp-field">
                            <label>SKU</label>
                            <input
                                type="text"
                                name="variants[{{ $index }}][sku]"
                                value="{{ data_get($variant, 'sku', '') }}"
                                placeholder="Optional SKU"
                            >
                        </div>

                        <div class="sp-field">
                            <label>Price (Rp)</label>
                            <input
                                type="number"
                                name="variants[{{ $index }}][price]"
                                min="0"
                                value="{{ data_get($variant, 'price', '') }}"
                                placeholder="Uses product price if empty"
                            >
                        </div>

                        <div class="sp-field">
                            <label>Stock</label>
                            <input
                                type="number"
                                name="variants[{{ $index }}][stock]"
                                min="0"
                                value="{{ data_get($variant, 'stock', '') }}"
                                placeholder="0"
                            >
                        </div>

                        <button type="button" class="sp-remove-variant" aria-label="Remove variant">
                            Remove
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="sp-form-actions">
            <a href="{{ route('seller.products.index') }}" class="sp-back-btn">
                Cancel
            </a>

            <button type="submit" class="sp-primary-btn">
                {{ $isEdit ? 'Save Changes' : 'Publish Product' }}
            </button>
        </div>
    </form>
</div>

<script src="{{ asset('js/seller-products.js') }}" defer></script>
@endsection
