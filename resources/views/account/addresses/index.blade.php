@extends('layouts.app')

@section('title', 'Saved Addresses — DEWISH')


@section('content')
    @include('partials.navbar')
    <link rel="stylesheet" href="{{ asset('css/account-addresses.css') }}">

    <main class="address-page">
        <div class="address-heading">
            <div>
                <span class="address-eyebrow">A LITTLE PLACE TO CALL HOME</span>
                <h1>Your <em>addresses.</em></h1>
                <p>Keep your delivery details ready for your next beauty haul.</p>
            </div>

            <a href="{{ url()->previous() }}" class="address-back-link">
                ← Go back
            </a>
        </div>

        @if (session('success'))
            <div class="address-alert address-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="address-alert address-alert-error">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="address-content">
            <div class="address-section-heading">
                <div>
                    <span class="address-eyebrow">YOUR DELIVERY DETAILS</span>
                    <h2>Saved addresses</h2>
                </div>
                <span class="address-count">
                    {{ $addresses->count() }} {{ \Illuminate\Support\Str::plural('address', $addresses->count()) }}
                </span>
            </div>

            <div class="address-list">
                @forelse ($addresses as $address)
                    <article class="address-card {{ $address->is_default ? 'is-default' : '' }}">
                        <div class="address-card-top">
                            <div class="address-card-label">
                                <span class="address-pin">⌖</span>
                                <div>
                                    <h3>{{ $address->label }}</h3>
                                    @if ($address->is_default)
                                        <span class="address-default-tag">DEFAULT ADDRESS</span>
                                    @endif
                                </div>
                            </div>

                            <span class="address-card-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <div class="address-recipient">
                            <strong>{{ $address->recipient_name }}</strong>
                            <span>{{ $address->phone }}</span>
                        </div>

                        <p class="address-full-text">
                            {{ $address->full_address }},
                            {{ $address->district }},
                            {{ $address->city }},
                            {{ $address->province }}
                            {{ $address->postal_code }}
                        </p>

                        @if ($address->notes)
                            <p class="address-note">
                                Delivery note: {{ $address->notes }}
                            </p>
                        @endif

                        <div class="address-card-actions">
                            <details class="address-edit-details">
                                <summary>Edit address</summary>

                                <form action="{{ route('account.addresses.update', $address->id) }}" method="POST"
                                    class="address-form address-edit-form">
                                    @csrf
                                    @method('PUT')

                                    <div class="address-form-grid">
                                        <div class="address-field">
                                            <label>Address label</label>
                                            <input type="text" name="label" maxlength="100"
                                                value="{{ $address->label }}" required>
                                        </div>

                                        <div class="address-field">
                                            <label>Recipient name</label>
                                            <input type="text" name="recipient" maxlength="255"
                                                value="{{ $address->recipient_name }}" required>
                                        </div>

                                        <div class="address-field">
                                            <label>Phone number</label>
                                            <input type="text" name="phone" maxlength="30"
                                                value="{{ $address->phone }}" required>
                                        </div>

                                        <div class="address-field">
                                            <label>Province</label>
                                            <input type="text" name="province" maxlength="100"
                                                value="{{ $address->province }}" required>
                                        </div>

                                        <div class="address-field">
                                            <label>City / Regency</label>
                                            <input type="text" name="city" maxlength="100"
                                                value="{{ $address->city }}" required>
                                        </div>

                                        <div class="address-field">
                                            <label>District</label>
                                            <input type="text" name="district" maxlength="100"
                                                value="{{ $address->district }}" required>
                                        </div>

                                        <div class="address-field">
                                            <label>Postal code</label>
                                            <input type="text" name="postal" maxlength="20"
                                                value="{{ $address->postal_code }}" required>
                                        </div>

                                        <div class="address-field address-field-full">
                                            <label>Full address</label>
                                            <textarea name="detail" rows="3" maxlength="1000" required>{{ $address->full_address }}</textarea>
                                        </div>

                                        <div class="address-field address-field-full">
                                            <label>Delivery notes <span>(optional)</span></label>
                                            <textarea name="notes" rows="2" maxlength="500">{{ $address->notes }}</textarea>
                                        </div>
                                    </div>

                                    <label class="address-default-option">
                                        <input type="checkbox" name="is_default" value="1"
                                            {{ $address->is_default ? 'checked' : '' }}>
                                        <span>Set as my default address</span>
                                    </label>

                                    <button type="submit" class="address-save-button">
                                        Save changes
                                    </button>
                                </form>
                            </details>

                            <form action="{{ route('account.addresses.destroy', $address->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this address?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="address-delete-button">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="address-empty">
                        <span class="address-empty-icon">⌂</span>
                        <h3>No saved addresses yet.</h3>
                        <p>Add your first delivery address to make checkout easier.</p>
                    </div>
                @endforelse
            </div>

            <section class="address-add-section" id="add-address">
                <div class="address-add-heading">
                    <span class="address-eyebrow">SOMETHING NEW</span>
                    <h2>Add a new address<span>.</span></h2>
                    <p>Save another place for your DEWISH deliveries.</p>
                </div>

                <form action="{{ route('account.addresses.store') }}" method="POST" class="address-form">
                    @csrf

                    <div class="address-form-grid">
                        <div class="address-field">
                            <label>Address label</label>
                            <input type="text" name="label" maxlength="100"
                                placeholder="e.g. Home, Office, Mom's house" value="{{ old('label') }}" required>
                        </div>

                        <div class="address-field">
                            <label>Recipient name</label>
                            <input type="text" name="recipient" maxlength="255" placeholder="Full name"
                                value="{{ old('recipient') }}" required>
                        </div>

                        <div class="address-field">
                            <label>Phone number</label>
                            <input type="text" name="phone" maxlength="30" placeholder="08xxxxxxxxxx"
                                value="{{ old('phone') }}" required>
                        </div>

                        <div class="address-field">
                            <label>Province</label>
                            <input type="text" name="province" maxlength="100" placeholder="Province"
                                value="{{ old('province') }}" required>
                        </div>

                        <div class="address-field">
                            <label>City / Regency</label>
                            <input type="text" name="city" maxlength="100" placeholder="City or regency"
                                value="{{ old('city') }}" required>
                        </div>

                        <div class="address-field">
                            <label>District</label>
                            <input type="text" name="district" maxlength="100" placeholder="District"
                                value="{{ old('district') }}" required>
                        </div>

                        <div class="address-field">
                            <label>Postal code</label>
                            <input type="text" name="postal" maxlength="20" placeholder="Postal code"
                                value="{{ old('postal') }}" required>
                        </div>

                        <div class="address-field address-field-full">
                            <label>Full address</label>
                            <textarea name="detail" rows="3" maxlength="1000" placeholder="Street, building, house number, RT/RW..."
                                required>{{ old('detail') }}</textarea>
                        </div>

                        <div class="address-field address-field-full">
                            <label>Delivery notes <span>(optional)</span></label>
                            <textarea name="notes" rows="2" maxlength="500" placeholder="Landmark, gate instructions, or other details">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <label class="address-default-option">
                        <input type="checkbox" name="is_default" value="1"
                            {{ old('is_default') ? 'checked' : '' }}>
                        <span>Set as my default address</span>
                    </label>

                    <button type="submit" class="address-save-button">
                        Save new address <span>→</span>
                    </button>
                </form>
            </section>
        </section>
    </main>

    @include('partials.footer')
@endsection
