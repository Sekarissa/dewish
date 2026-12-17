@extends('layouts.app')

@section('title', 'Edit Profile — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')

    @include('partials.navbar')

    <main class="customer-page profile-edit-page">

        <div class="customer-heading">
            <span class="eyebrow">A LITTLE UPDATE</span>
            <h1>Edit <em>profile.</em></h1>
            <p>Keep your personal details lovely and up to date.</p>
        </div>

        <div class="profile-edit-card">

            <a href="{{ route('account') }}" class="profile-back">
                ← Back to My Account
            </a>

            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="avatar-upload-area">

                    <div class="avatar-preview">
                        @if ($user->avatar)
                            <img id="avatarPreview" src="{{ asset('storage/' . $user->avatar) }}" alt="Profile photo">
                        @else
                            <div id="avatarFallback">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <img id="avatarPreview" src="" alt="Profile photo" hidden>
                        @endif
                    </div>

                    <div class="avatar-upload-info">
                        <strong>Your profile picture</strong>
                        <p>JPG, PNG or WEBP. Maximum 2 MB.</p>

                        <label for="avatarInput" class="avatar-upload-button">
                            Choose Photo
                        </label>

                        <input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/webp"
                            hidden>

                        @error('avatar')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="profile-edit-fields">

                    <label>
                        Full Name
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        Email Address
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        Phone Number
                        <input type="tel" name="phone" placeholder="08xxxxxxxxxx"
                            value="{{ old('phone', $user->phone) }}">
                        @error('phone')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        Date of Birth
                        <input type="date" name="date_of_birth"
                            value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                            max="{{ now()->format('Y-m-d') }}">
                        @error('date_of_birth')
                            <small class="profile-error">{{ $message }}</small>
                        @enderror
                    </label>

                </div>

                <div class="profile-edit-actions">
                    <a href="{{ route('account') }}" class="profile-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="primary-action">
                        Save Changes →
                    </button>
                </div>

            </form>

        </div>

    </main>

    @include('partials.footer')

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('avatarInput');
            const preview = document.getElementById('avatarPreview');
            const fallback = document.getElementById('avatarFallback');

            if (!input || !preview) return;

            input.addEventListener('change', function() {
                const file = this.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) return;

                preview.src = URL.createObjectURL(file);
                preview.hidden = false;

                if (fallback) {
                    fallback.hidden = true;
                }
            });
        });
    </script>
@endpush
