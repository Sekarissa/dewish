@extends('layouts.app')

@section('title', 'Become a Seller — DEWISH')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
@endpush

@section('content')

    @include('partials.navbar')
    <div class="seller-apply-page">

        <div class="seller-apply-heading">
            <span class="seller-apply-eyebrow">GROW WITH DEWISH</span>
            <h1>Let's build something <em>beautiful.</em></h1>
            <p>Join our beauty community and start growing your business with DEWISH.</p>
        </div>

        @if (session('success'))
            <div class="seller-alert seller-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="seller-alert seller-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="seller-alert seller-alert-info">
                {{ session('info') }}
            </div>
        @endif

        @if ($application && $application->status === 'pending')

            <div class="seller-status-card">
                <span class="seller-status-icon">◷</span>
                <span class="seller-apply-eyebrow">APPLICATION RECEIVED</span>
                <h2>Your application is being reviewed.</h2>
                <p>
                    Pengajuan toko <strong>{{ $application->store_name }}</strong>
                    sedang diperiksa oleh tim DEWISH.
                </p>
                <span class="seller-status-badge pending">PENDING REVIEW</span>
            </div>
        @elseif($application && $application->status === 'approved')
            <div class="seller-status-card">
                <span class="seller-status-icon">♡</span>
                <span class="seller-apply-eyebrow">WELCOME TO DEWISH</span>
                <h2>Your store is officially approved!</h2>
                <p>
                    Selamat! Pengajuan <strong>{{ $application->store_name }}</strong>
                    sudah disetujui. kamu sekarang sudah terdaftar sebagai seller DEWISH.
                </p>
                <span class="seller-status-badge approved">APPROVED</span>
            </div>
        @else
            @if ($application && $application->status === 'rejected')
                <div class="seller-alert seller-alert-error">
                    <strong>Your previous application was rejected.</strong>
                    <p>{{ $application->rejection_reason }}</p>
                    <p>Perbaiki data pengajuan kamu, lalu kirim ulang.</p>
                </div>
            @endif

            <form action="{{ route('seller.apply.store') }}" method="POST" enctype="multipart/form-data"
                class="seller-apply-form">
                @csrf

                <div class="seller-form-section">
                    <span class="seller-section-number">01</span>
                    <div>
                        <h2>Choose your store type</h2>
                        <p>Tell us what kind of beauty business you want to build.</p>
                    </div>
                </div>

                <div class="seller-type-options">

                    <label class="seller-type-option">
                        <input type="radio" name="store_type" value="reseller"
                            {{ old('store_type', $application->store_type ?? 'reseller') === 'reseller' ? 'checked' : '' }}>

                        <span class="seller-type-content">
                            <span class="seller-type-icon">✿</span>
                            <strong>Reseller Store</strong>
                            <small>
                                Sell beauty products from existing brands.
                                No brand ownership required.
                            </small>
                            <span class="seller-type-check">SELECT</span>
                        </span>
                    </label>

                    <label class="seller-type-option">
                        <input type="radio" name="store_type" value="official"
                            {{ old('store_type', $application->store_type ?? '') === 'official' ? 'checked' : '' }}>

                        <span class="seller-type-content">
                            <span class="seller-type-icon">✧</span>
                            <strong>Official Store</strong>
                            <small>
                                Register your own beauty brand and become
                                a verified official store.
                            </small>
                            <span class="seller-type-check">SELECT</span>
                        </span>
                    </label>

                </div>

                @error('store_type')
                    <small class="seller-field-error">{{ $message }}</small>
                @enderror

                <div class="seller-form-section">
                    <span class="seller-section-number">02</span>
                    <div>
                        <h2>Store information</h2>
                        <p>Basic information about your store.</p>
                    </div>
                </div>

                <div class="seller-form-grid">

                    <div class="seller-field seller-field-full">
                        <label for="store_name">Store name <span>*</span></label>
                        <input type="text" id="store_name" name="store_name"
                            value="{{ old('store_name', $application->store_name ?? '') }}"
                            placeholder="Enter your store name" required>
                        @error('store_name')
                            <small class="seller-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="seller-field seller-field-full">
                        <label for="description">Store description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Tell us a little about your store...">{{ old('description', $application->description ?? '') }}</textarea>
                        @error('description')
                            <small class="seller-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="seller-official-fields" id="officialStoreFields">

                    <div class="seller-form-section">
                        <span class="seller-section-number">03</span>
                        <div>
                            <h2>Official brand information</h2>
                            <p>Complete these details to verify your brand ownership.</p>
                        </div>
                    </div>

                    <div class="seller-form-grid">

                        <div class="seller-field seller-field-full">
                            <label for="brand_name">Brand name <span>*</span></label>
                            <input type="text" id="brand_name" name="brand_name"
                                value="{{ old('brand_name', $application->brand_name ?? '') }}" data-official-required
                                placeholder="Your registered brand name">
                            @error('brand_name')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-field seller-field-full">
                            <label for="office_address">Office address <span>*</span></label>
                            <textarea id="office_address" name="office_address" rows="3" data-official-required
                                placeholder="Complete office address">{{ old('office_address', $application->office_address ?? '') }}</textarea>
                            @error('office_address')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-field seller-field-full">
                            <label for="factory_address">Main factory address <span>*</span></label>
                            <textarea id="factory_address" name="factory_address" rows="3" data-official-required
                                placeholder="Complete main factory address">{{ old('factory_address', $application->factory_address ?? '') }}</textarea>
                            @error('factory_address')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-field">
                            <label for="ceo_name">CEO name <span>*</span></label>
                            <input type="text" id="ceo_name" name="ceo_name"
                                value="{{ old('ceo_name', $application->ceo_name ?? '') }}" data-official-required
                                placeholder="Full name">
                            @error('ceo_name')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-field">
                            <label for="office_phone">Office phone <span>*</span></label>
                            <input type="tel" id="office_phone" name="office_phone"
                                value="{{ old('office_phone', $application->office_phone ?? '') }}" data-official-required
                                placeholder="e.g. 021xxxxxxx">
                            @error('office_phone')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-field seller-field-full">
                            <label for="office_email">Office email <span>*</span></label>
                            <input type="email" id="office_email" name="office_email"
                                value="{{ old('office_email', $application->office_email ?? '') }}" data-official-required
                                placeholder="business@example.com">
                            @error('office_email')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="seller-form-section seller-document-heading">
                        <span class="seller-section-number">04</span>
                        <div>
                            <h2>Verification documents</h2>
                            <p>Upload clear copies of your official business documents. PDF, JPG, JPEG, or PNG, maximum 5 MB
                                each.</p>
                        </div>
                    </div>

                    <div class="seller-document-grid">

                        <div class="seller-document-field">
                            <label for="bpom_document">BPOM document <span>*</span></label>
                            <input type="file" id="bpom_document" name="bpom_document" accept=".pdf,.jpg,.jpeg,.png"
                                data-official-required>
                            @error('bpom_document')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-document-field">
                            <label for="copyright_document">Copyright document <span>*</span></label>
                            <input type="file" id="copyright_document" name="copyright_document"
                                accept=".pdf,.jpg,.jpeg,.png" data-official-required>
                            @error('copyright_document')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="seller-document-field">
                            <label for="business_permit_document">Business permit document <span>*</span></label>
                            <input type="file" id="business_permit_document" name="business_permit_document"
                                accept=".pdf,.jpg,.jpeg,.png" data-official-required>
                            @error('business_permit_document')
                                <small class="seller-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="seller-form-footer">
                    <p>By submitting, you agree to DEWISH seller verification process.</p>
                    <button type="submit" class="seller-submit-button">
                        SUBMIT APPLICATION <span>→</span>
                    </button>
                </div>

            </form>
        @endif

    </div>
@endsection
