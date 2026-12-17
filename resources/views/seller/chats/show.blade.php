@extends('layouts.app')

@section('title', 'Customer Chat — Seller Studio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/store-chat.css') }}">
@endpush

@section('content')
    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <main class="seller-dashboard-content">
            <a href="{{ route('seller.chats.index') }}" class="chat-back-link">
                ← Back to inbox
            </a>

            <section class="chat-room seller-chat-room">
                <header class="chat-room-header">
                    <div class="chat-avatar">
                        @if ($conversation->customer?->avatar)
                            <img src="{{ asset('storage/' . $conversation->customer->avatar) }}"
                                alt="{{ $conversation->customer->name }}">
                        @else
                            <span>
                                {{ strtoupper(substr($conversation->customer?->name ?? 'C', 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <h2>{{ $conversation->customer?->name ?? 'Customer' }}</h2>
                        <span>Customer</span>
                    </div>
                </header>

                <div class="chat-messages">
                    @forelse ($conversation->messages as $message)
                        <div
                            class="chat-message-row {{ (int) $message->sender_id === (int) auth()->id() ? 'mine' : 'theirs' }}">
                            <div class="chat-message-bubble">
                                <p>{{ $message->message }}</p>

                                <div class="chat-message-meta">
                                    <time>{{ $message->created_at->format('H:i') }}</time>

                                    @if ((int) $message->sender_id === (int) auth()->id())
                                        <span>
                                            {{ $message->read_at ? '✓✓' : '✓' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="chat-empty chat-empty-room">
                            <span>♡</span>
                            <h3>Start the conversation</h3>
                            <p>Send a friendly message to your customer.</p>
                        </div>
                    @endforelse
                </div>

                <form action="{{ route('seller.chats.send', $conversation->id) }}" method="POST" class="chat-compose">
                    @csrf

                    <textarea name="message" rows="1" placeholder="Write a message to your customer..." maxlength="5000" required>{{ old('message') }}</textarea>

                    <button type="submit">SEND ↗</button>
                </form>

                @error('message')
                    <p class="chat-error">{{ $message }}</p>
                @enderror

                @if (session('success'))
                    <p class="chat-success">{{ session('success') }}</p>
                @endif
            </section>
        </main>
    </div>
@endsection
