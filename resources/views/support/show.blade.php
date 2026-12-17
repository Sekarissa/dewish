@extends('layouts.app')

@section('title', 'Ticket Details — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="support-page support-detail-page">
        <a href="{{ route('support.index') }}" class="support-back-link">← My Tickets</a>

        <section class="support-detail-heading">
            <span class="support-eyebrow">{{ $ticket->ticket_number }}</span>
            <h1>{{ $ticket->subject }}</h1>
            <div class="support-detail-meta">
                <span>{{ ucfirst(str_replace('_', ' ', $ticket->category)) }}</span>
                <span class="support-status {{ $ticket->status }}">
                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </div>
        </section>

        @if (session('success'))
            <div class="support-alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="support-alert error">{{ session('error') }}</div>
        @endif

        <section class="support-conversation">
            <div class="support-conversation-heading">
                <h2>Conversation</h2>
                <span>{{ $ticket->messages->count() }} messages</span>
            </div>

            @foreach ($ticket->messages as $message)
                <article
                    class="support-message {{ $message->sender_role === 'customer' ? 'customer-message' : 'admin-message' }}">
                    <div class="support-message-top">
                        <strong>{{ $message->sender_role === 'customer' ? 'You' : 'DEWISH Beauty Besties' }}</strong>
                        <time>{{ $message->created_at->format('d M Y, H:i') }}</time>
                    </div>
                    <p>{{ $message->message }}</p>
                </article>
            @endforeach
        </section>

        @if (!in_array($ticket->status, ['resolved', 'closed'], true))
            <form action="{{ route('support.reply', $ticket) }}" method="POST" class="support-reply-form">
                @csrf
                <label for="message">Write a reply</label>
                <textarea name="message" id="message" rows="4" maxlength="5000" placeholder="Type your message here..."
                    required>{{ old('message') }}</textarea>
                @error('message')
                    <small class="support-error">{{ $message }}</small>
                @enderror
                <button type="submit" class="support-primary-btn">Send Reply</button>
            </form>
        @else
            <div class="support-closed-note">
                This ticket has been closed. Create a new ticket if you need further assistance.
            </div>
        @endif
    </main>
@endsection
