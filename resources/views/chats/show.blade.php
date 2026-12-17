@extends('layouts.app')

@section('title', 'Chat — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store-chat.css') }}">
@endpush

@section('content')
    @include('partials.navbar')

    <main class="chat-page chat-room-page">
        <a href="{{ route('chats.index') }}" class="chat-back-link">
            ← Back to my chats
        </a>

        <section class="chat-room">
            <header class="chat-room-header">
                <div class="chat-avatar">
                    @if ($conversation->store?->logo)
                        <img src="{{ asset('storage/' . $conversation->store->logo) }}"
                            alt="{{ $conversation->store->name }}">
                    @else
                        <span>{{ strtoupper(substr($conversation->store?->name ?? 'S', 0, 1)) }}</span>
                    @endif
                </div>

                <div>
                    <h2>{{ $conversation->store?->name ?? 'Store' }}</h2>
                    <span>DEWISH Seller</span>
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
                        <h3>Say hello!</h3>
                        <p>Ask the seller anything about their products.</p>
                    </div>
                @endforelse
            </div>

            <form action="{{ route('chats.send', $conversation->id) }}" method="POST" class="chat-compose">
                @csrf

                <textarea name="message" rows="1" placeholder="Write a message..." maxlength="5000" required>{{ old('message') }}</textarea>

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

    @include('partials.footer')
@endsection
