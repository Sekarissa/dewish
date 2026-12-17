@extends('layouts.admin')

@section('title', 'Ticket Details')

@section('content')
    <div class="admin-reports-page">

        <a href="{{ route('admin.reports.index') }}" class="admin-report-back">
            ← Back to Reports
        </a>

        <div class="admin-report-detail-heading">
            <div>
                <span class="admin-eyebrow">{{ $ticket->ticket_number }}</span>
                <h1>{{ $ticket->subject }}</h1>
                <p>
                    {{ ucfirst(str_replace('_', ' ', $ticket->category)) }}
                    · Created {{ $ticket->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <span class="admin-report-status {{ $ticket->status }}">
                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
            </span>
        </div>

        @if (session('success'))
            <div class="admin-report-alert success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="admin-report-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="admin-report-customer-card">
            <div>
                <span>Customer</span>
                <strong>{{ $ticket->user?->name ?? 'Deleted User' }}</strong>
            </div>

            <div>
                <span>Email</span>
                <strong>{{ $ticket->user?->email ?? '-' }}</strong>
            </div>

            <div>
                <span>Ticket Number</span>
                <strong>{{ $ticket->ticket_number }}</strong>
            </div>
        </div>

        <div class="admin-report-detail-grid">

            <section class="admin-report-conversation">
                <div class="admin-report-section-heading">
                    <h2>Conversation</h2>
                    <span>{{ $ticket->messages->count() }} messages</span>
                </div>

                @forelse ($ticket->messages as $message)
                    <article
                        class="admin-report-message {{ $message->sender_role === 'admin' ? 'from-admin' : 'from-customer' }}">
                        <div class="admin-report-message-top">
                            <strong>
                                {{ $message->sender_role === 'admin' ? 'DEWISH Admin' : $message->user?->name ?? 'Customer' }}
                            </strong>

                            <time>{{ $message->created_at->format('d M Y, H:i') }}</time>
                        </div>

                        <p>{{ $message->message }}</p>
                    </article>
                @empty
                    <p>No messages in this ticket.</p>
                @endforelse

                @if (!in_array($ticket->status, ['resolved', 'closed'], true))
                    <form action="{{ route('admin.reports.reply', $ticket) }}" method="POST"
                        class="admin-report-reply-form">
                        @csrf

                        <label for="message">Reply to Customer</label>

                        <textarea name="message" id="message" rows="5" maxlength="5000" placeholder="Write your response..." required>{{ old('message') }}</textarea>

                        @error('message')
                            <small class="admin-report-error">{{ $message }}</small>
                        @enderror

                        <button type="submit">Send Reply</button>
                    </form>
                @else
                    <div class="admin-report-closed-note">
                        This ticket is closed. Change its status to Open if a new reply is needed.
                    </div>
                @endif
            </section>

            <aside class="admin-report-sidebar">
                <div class="admin-report-side-card">
                    <h3>Ticket Management</h3>

                    <form action="{{ route('admin.reports.update-status', $ticket) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <label for="status">Ticket Status</label>

                        <select name="status" id="status" required>
                            @foreach ([
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ] as $value => $label)
                                <option value="{{ $value }}" @selected($ticket->status === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit">Update Status</button>
                    </form>
                </div>

                <div class="admin-report-side-card">
                    <h3>Ticket Information</h3>

                    <div class="admin-report-info-row">
                        <span>Category</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', $ticket->category)) }}</strong>
                    </div>

                    <div class="admin-report-info-row">
                        <span>Created</span>
                        <strong>{{ $ticket->created_at->format('d M Y') }}</strong>
                    </div>

                    <div class="admin-report-info-row">
                        <span>Last Activity</span>
                        <strong>{{ $ticket->last_message_at?->format('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                </div>
            </aside>

        </div>
    </div>
@endsection
