@extends('layouts.admin')

@section('title', 'Reports & Customer Service')

@section('content')
    <div class="admin-reports-page">

        <div class="admin-page-heading">
            <div>
                <span class="admin-eyebrow">CUSTOMER CARE</span>
                <h1>Reports & Customer Service</h1>
                <p>Manage customer questions, complaints, and support tickets.</p>
            </div>
        </div>

        <div class="admin-report-stats">
            <div class="admin-report-stat">
                <span>Total Tickets</span>
                <strong>{{ $stats['total'] }}</strong>
            </div>

            <div class="admin-report-stat">
                <span>Open</span>
                <strong>{{ $stats['open'] }}</strong>
            </div>

            <div class="admin-report-stat">
                <span>In Progress</span>
                <strong>{{ $stats['in_progress'] }}</strong>
            </div>

            <div class="admin-report-stat">
                <span>Resolved</span>
                <strong>{{ $stats['resolved'] }}</strong>
            </div>
        </div>

        @if (session('success'))
            <div class="admin-report-alert success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.reports.index') }}" method="GET" class="admin-report-filter">
            <input type="search" name="search" value="{{ request('search') }}"
                placeholder="Search ticket, subject, customer...">

            <select name="status">
                <option value="">All Statuses</option>
                @foreach ([
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="category">
                <option value="">All Categories</option>
                @foreach ([
            'order' => 'Order',
            'payment' => 'Payment',
            'product' => 'Product',
            'store' => 'Store',
            'account' => 'Account',
            'refund' => 'Return / Refund',
            'other' => 'Other',
        ] as $value => $label)
                    <option value="{{ $value }}" @selected(request('category') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Filter</button>
            <a href="{{ route('admin.reports.index') }}">Reset</a>
        </form>

        <div class="admin-report-table-wrap">
            <table class="admin-report-table">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Customer</th>
                        <th>Category</th>
                        <th>Subject</th>
                        <th>Messages</th>
                        <th>Status</th>
                        <th>Last Activity</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td>
                                <strong>{{ $ticket->ticket_number }}</strong>
                            </td>

                            <td>
                                <strong>{{ $ticket->user?->name ?? 'Deleted User' }}</strong>
                                <small>{{ $ticket->user?->email ?? '-' }}</small>
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $ticket->category)) }}
                            </td>

                            <td>{{ $ticket->subject }}</td>

                            <td>{{ $ticket->messages_count }}</td>

                            <td>
                                <span class="admin-report-status {{ $ticket->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $ticket->last_message_at?->format('d M Y, H:i') ?? $ticket->created_at->format('d M Y, H:i') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.reports.show', $ticket) }}" class="admin-report-view">
                                    View Ticket →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-report-empty">
                                No support tickets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-report-pagination">
            {{ $tickets->links() }}
        </div>

    </div>
@endsection
