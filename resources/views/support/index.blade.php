@extends('layouts.app')

@section('title', 'Customer Service — DEWISH')

@section('content')
    @include('partials.navbar')

    <main class="support-page">
        <section class="support-heading">
            <span class="support-eyebrow">WE'RE HERE FOR YOU</span>
            <h1>How can we help?</h1>
            <p>Need a hand with something? Our Beauty Besties are ready to help.</p>
            <a href="{{ route('support.create') }}" class="support-primary-btn">Create a Ticket +</a>
        </section>

        <section class="support-content">
            <div class="support-section-heading">
                <div>
                    <span class="support-eyebrow">YOUR SUPPORT HISTORY</span>
                    <h2>My Tickets</h2>
                </div>
                <span>{{ $tickets->total() }} tickets</span>
            </div>

            @if (session('success'))
                <div class="support-alert success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="support-alert error">{{ session('error') }}</div>
            @endif

            @forelse ($tickets as $ticket)
                <a href="{{ route('support.show', $ticket) }}" class="support-ticket-card">
                    <div class="support-ticket-info">
                        <span class="support-ticket-number">{{ $ticket->ticket_number }}</span>
                        <h3>{{ $ticket->subject }}</h3>
                        <p>
                            {{ ucfirst(str_replace('_', ' ', $ticket->category)) }}
                            <span>·</span>
                            {{ $ticket->created_at->format('d M Y') }}
                        </p>
                    </div>

                    <div class="support-ticket-meta">
                        <span class="support-status {{ $ticket->status }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                        <span class="support-message-count">
                            {{ $ticket->messages_count }} messages
                        </span>
                    </div>
                </a>
            @empty
                <div class="support-empty">
                    <div class="support-empty-icon">♡</div>
                    <h3>No tickets yet</h3>
                    <p>Your support conversations will appear here.</p>
                    <a href="{{ route('support.create') }}">Talk to our team</a>
                </div>
            @endforelse

            <div class="support-pagination">
                {{ $tickets->links() }}
            </div>
        </section>
    </main>
@endsection
