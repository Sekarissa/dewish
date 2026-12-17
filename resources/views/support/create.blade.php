@extends('layouts.app')

@section('title', 'New Support Ticket — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="support-page support-form-page">
        <a href="{{ route('support.index') }}" class="support-back-link">← Back to Customer Service</a>

        <section class="support-form-heading">
            <span class="support-eyebrow">LET'S SORT THINGS OUT</span>
            <h1>Tell us what's happening.</h1>
            <p>Share the details below and our team will get back to you.</p>
        </section>

        <form action="{{ route('support.store') }}" method="POST" class="support-form">
            @csrf

            <div class="support-form-group">
                <label for="category">What do you need help with?</label>
                <select name="category" id="category" required>
                    <option value="">Select a category</option>
                    <option value="order" {{ old('category') === 'order' ? 'selected' : '' }}>Order</option>
                    <option value="payment" {{ old('category') === 'payment' ? 'selected' : '' }}>Payment</option>
                    <option value="product" {{ old('category') === 'product' ? 'selected' : '' }}>Product</option>
                    <option value="store" {{ old('category') === 'store' ? 'selected' : '' }}>Store</option>
                    <option value="account" {{ old('category') === 'account' ? 'selected' : '' }}>Account</option>
                    <option value="refund" {{ old('category') === 'refund' ? 'selected' : '' }}>Return / Refund</option>
                    <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category')
                    <small class="support-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="support-form-group">
                <label for="subject">Subject</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                    placeholder="Briefly describe your issue" maxlength="150" required>
                @error('subject')
                    <small class="support-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="support-form-group">
                <label for="message">Message</label>
                <textarea name="message" id="message" rows="7" maxlength="5000"
                    placeholder="Tell us more about what happened..." required>{{ old('message') }}</textarea>
                @error('message')
                    <small class="support-error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="support-primary-btn">Send My Ticket</button>
        </form>
    </main>
@endsection
