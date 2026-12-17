@extends('layouts.app')

@section('title', 'Customer Chats — Seller Studio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/store-chat.css') }}">
@endpush

@section('content')
    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <main class="seller-dashboard-content">
            <section class="seller-chat-heading">
                <span class="chat-eyebrow">LET'S CONNECT</span>
                <h1>Customer <em>Chats.</em></h1>
                <p>Answer questions and build lovely connections with your customers.</p>
            </section>

            <section class="chat-list-card seller-chat-list-card">
                <div class="chat-list-heading">
                    <h2>Your Inbox</h2>
                    <span>{{ $conversations->total() }} conversations</span>
                </div>

                @forelse ($conversations as $conversation)
                    <a href="{{ route('seller.chats.show', $conversation->id) }}" class="chat-list-item">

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

                        <div class="chat-list-info">
                            <div class="chat-list-top">
                                <h3>{{ $conversation->customer?->name ?? 'Customer' }}</h3>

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
                                        No messages yet.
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
                        <h3>Your inbox is empty</h3>
                        <p>Customer conversations will appear here when someone contacts your store.</p>
                    </div>
                @endforelse

                @if ($conversations->hasPages())
                    <div class="chat-pagination">
                        {{ $conversations->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>
@endsection
