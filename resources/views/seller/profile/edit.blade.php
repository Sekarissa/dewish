@extends('layouts.app')

@section('title', 'My Profile — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller-profile.css') }}">
@endpush

@section('content')

    <div class="seller-profile-page">

        <div class="seller-profile-heading">
            <a href="{{ route('seller.dashboard') }}" class="seller-back-link">
                ← Back to Seller Center
            </a>

            <span class="seller-eyebrow">SELLER CENTER</span>
            <h1>My Profile</h1>
            <p>Manage your personal information and account details.</p>
        </div>

        @if (session('success'))
            <div class="seller-profile-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="seller-profile-errors">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data"
            class="seller-profile-card">
            @csrf
            @method('PUT')

            @if ($isOfficialStore && $store)
                <div class="seller-banner-section">
                    <div class="seller-banner-heading">
                        <div>
                            <h3>Store Banner</h3>
                            <p>This banner may be featured on the DEWISH homepage.</p>
                        </div>

                        <span class="seller-banner-badge">OFFICIAL STORE</span>
                    </div>

                    <div class="seller-banner-preview">
                        @if ($store->banner)
                            <img id="sellerBannerPreview" src="{{ asset('storage/' . $store->banner) }}" alt="Store banner">
                        @else
                            <div class="seller-banner-placeholder" id="sellerBannerPlaceholder">
                                <span>YOUR STORE, YOUR STORY</span>
                                <small>Upload a beautiful banner for your store.</small>
                            </div>

                            <img id="sellerBannerPreview" alt="Store banner" hidden>
                        @endif
                    </div>

                    <label for="sellerBannerInput" class="seller-upload-button">
                        {{ $store->banner ? 'Change banner' : 'Upload banner' }}
                    </label>

                    <input type="file" name="banner" id="sellerBannerInput" accept=".jpg,.jpeg,.png,.webp" hidden>

                    <small class="seller-banner-note">
                        JPG, PNG, or WEBP. Maximum 5 MB. Recommended ratio 16:9.
                    </small>

                    @error('banner')
                        <small class="seller-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="seller-profile-divider"></div>
            @endif

            <div class="seller-avatar-section">
                <div class="seller-avatar-preview">
                    @if ($profile->avatar)
                        <img id="sellerAvatarPreview" src="{{ asset('storage/' . $profile->avatar) }}"
                            alt="Seller profile photo">
                    @else
                        <div class="seller-avatar-placeholder" id="sellerAvatarPlaceholder">
                            {{ strtoupper(substr($profile->full_name ?: 'S', 0, 1)) }}
                        </div>
                        <img id="sellerAvatarPreview" alt="Seller profile photo" hidden>
                    @endif
                </div>

                <div class="seller-avatar-info">
                    <h3>Profile photo</h3>
                    <p>Choose a photo that represents you.</p>

                    <label for="sellerAvatarInput" class="seller-upload-button">
                        Upload photo
                    </label>

                    <input type="file" name="avatar" id="sellerAvatarInput" accept=".jpg,.jpeg,.png,.webp" hidden>

                    <small>JPG, PNG, or WEBP. Maximum 2 MB.</small>
                </div>
            </div>

            <div class="seller-profile-divider"></div>

            <div class="seller-profile-fields">

                <div class="seller-field">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name" name="full_name"
                        value="{{ old('full_name', $profile->full_name) }}" placeholder="Enter your full name" required>
                    @error('full_name')
                        <small class="seller-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="seller-field">
                    <label for="contact_email">Contact email</label>
                    <input type="email" id="contact_email" name="contact_email"
                        value="{{ old('contact_email', $profile->contact_email) }}" placeholder="Enter your contact email"
                        required>
                    @error('contact_email')
                        <small class="seller-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="seller-field">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}"
                        placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <small class="seller-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="seller-field">
                    <label for="date_of_birth">Date of birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                        value="{{ old('date_of_birth', $profile->date_of_birth?->format('Y-m-d')) }}"
                        max="{{ date('Y-m-d') }}">
                    @error('date_of_birth')
                        <small class="seller-field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="seller-profile-actions">
                <a href="{{ route('seller.dashboard') }}" class="seller-cancel-button">
                    Cancel
                </a>

                <button type="submit" class="seller-save-button">
                    Save changes →
                </button>
            </div>

        </form>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/seller-profile.js') }}"></script>
@endpush
