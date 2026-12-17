@extends('layouts.app')

@section('title', 'My Chats — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store-chat.css') }}">
@endpush

@section('content')
    @include('partials.navbar')

    <main class="chat-page">
        <div class="chat-page-heading">
            <span class="chat-eyebrow">A LITTLE CONVERSATION</span>
            <h1>Your <em>Chats.</em></h1>
            <p>Stay connected with your favorite beauty stores.</p>
        </div>

        <section class="chat-list-card">
            <div class="chat-list-heading">
                <h2>All Conversations</h2>
                <span>{{ $conversations->total() }} conversations</span>
            </div>

            @forelse ($conversations as $conversation)
                <a href="{{ route('chats.show', $conversation->id) }}" class="chat-list-item">

                    <div class="chat-avatar">
                        @if ($conversation->store?->logo)
                            <img src="{{ asset('storage/' . $conversation->store->logo) }}"
                                alt="{{ $conversation->store->name }}">
                        @else
                            <span>{{ strtoupper(substr($conversation->store?->name ?? 'S', 0, 1)) }}</span>
                        @endif
                    </div>

                    <div class="chat-list-info">
                        <div class="chat-list-top">
                            <h3>{{ $conversation->store?->name ?? 'Store' }}</h3>

                            <time>
                                {{ $conversation->last_message_at
                                    ? $conversation->last_message_at->format('d M, H:i')
                                    : $conversation->created_at->format('d M, H:i') }}
                            </time>
                        </div>

                        <div class="chat-list-bottom">
                            <p>
                                @if ($conversation->latestMessage)
                                    @if ((int) $conversation->latestMessage->sender_id === (int) auth()->id())
                                        You:
                                    @endif
                                    {{ $conversation->latestMessage->message }}
                                @else
                                    Start a conversation with this store.
                                @endif
                            </p>

                            @if ($conversation->unread_count > 0)
                                <span class="chat-unread-badge">
                                    {{ $conversation->unread_count }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div class="chat-empty">
                    <span>♡</span>
                    <h3>No conversations yet</h3>
                    <p>Have a question about a product? Visit a store and start chatting with the seller.</p>
                    <a href="{{ route('shop') }}" class="chat-primary-button">
                        EXPLORE PRODUCTS
                    </a>
                </div>
            @endforelse

            @if ($conversations->hasPages())
                <div class="chat-pagination">
                    {{ $conversations->links() }}
                </div>
            @endif
        </section>
    </main>

    @include('partials.footer')
@endsection
