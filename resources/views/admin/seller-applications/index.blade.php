@extends('layouts.admin')

@section('title', 'Seller Applications — DEWISH')
@section('page-title', 'Seller Applications')

@section('content')

    <p style="color: #927e83; font-size: 13px; margin-bottom: 28px;">
        Review and manage requests from customers who want to become sellers.
    </p>

    @if (session('success'))
        <div class="admin-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="admin-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="admin-alert error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="admin-panel">

        <div class="admin-panel-header">
            <h2>Seller Applications</h2>

            <form method="GET" action="{{ route('admin.seller-applications.index') }}" class="admin-filter">

                <select name="status">
                    <option value="">All Applications</option>

                    <option value="pending" @selected(request('status') === 'pending')>
                        Pending
                    </option>

                    <option value="approved" @selected(request('status') === 'approved')>
                        Approved
                    </option>

                    <option value="rejected" @selected(request('status') === 'rejected')>
                        Rejected
                    </option>
                </select>

                <button type="submit">Filter</button>
            </form>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Store Name</th>
                        <th>Store Type</th>
                        <th>Application Details</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($applications as $application)

                        <tr>
                            {{-- APPLICANT --}}
                            <td>
                                <div class="admin-table-name">
                                    {{ $application->user?->name ?? 'Unknown User' }}
                                </div>

                                <div class="admin-table-muted">
                                    {{ $application->user?->email ?? '-' }}
                                </div>
                            </td>


                            {{-- STORE NAME --}}
                            <td>
                                <div class="admin-table-name">
                                    {{ $application->store_name }}
                                </div>

                                <span
                                    class="application-type-badge {{ $application->application_type === 'official_upgrade' ? 'upgrade' : 'registration' }}">
                                    {{ $application->application_type === 'official_upgrade' ? 'Official Store Upgrade' : 'Seller Registration' }}
                                </span>
                            </td>




                            {{-- STORE TYPE --}}
                            <td>
                                <span
                                    class="admin-status {{ $application->store_type === 'official' ? 'approved' : 'pending' }}">
                                    {{ ucfirst($application->store_type ?? 'reseller') }}
                                </span>
                            </td>

                            {{-- APPLICATION DETAILS --}}
                            <td>
                                <details>
                                    <summary style="cursor: pointer; color: #6f263d; font-size: 12px; font-weight: 600;">
                                        View Details
                                    </summary>

                                    <div
                                        style="min-width: 240px; max-width: 360px; padding-top: 12px; font-size: 12px; line-height: 1.8;">

                                        <strong>Description</strong>
                                        <p>
                                            {{ $application->description ?: 'No description provided.' }}
                                        </p>

                                        @if ($application->store_type === 'official')
                                            <hr style="border: 0; border-top: 1px solid #eadbd5; margin: 12px 0;">

                                            <strong>Official Store Verification</strong>

                                            <p>
                                                <strong>Brand:</strong>
                                                {{ $application->brand_name }}
                                            </p>

                                            <p>
                                                <strong>Office Address:</strong>
                                                {{ $application->office_address }}
                                            </p>

                                            <p>
                                                <strong>Factory Address:</strong>
                                                {{ $application->factory_address }}
                                            </p>

                                            <p>
                                                <strong>CEO:</strong>
                                                {{ $application->ceo_name }}
                                            </p>

                                            <p>
                                                <strong>Office Phone:</strong>
                                                {{ $application->office_phone }}
                                            </p>

                                            <p>
                                                <strong>Office Email:</strong>
                                                {{ $application->office_email }}
                                            </p>

                                            <hr style="border: 0; border-top: 1px solid #eadbd5; margin: 12px 0;">

                                            <strong>Verification Documents</strong>

                                            <div style="display: grid; gap: 8px; margin-top: 8px;">

                                                @if ($application->bpom_document)
                                                    <a
                                                        href="{{ route('admin.seller-applications.document', [$application, 'bpom']) }}">
                                                        View BPOM Document
                                                    </a>
                                                @else
                                                    <span>BPOM document unavailable</span>
                                                @endif

                                                @if ($application->copyright_document)
                                                    <a
                                                        href="{{ route('admin.seller-applications.document', [$application, 'copyright']) }}">
                                                        View Copyright Document
                                                    </a>
                                                @else
                                                    <span>Copyright document unavailable</span>
                                                @endif

                                                @if ($application->business_permit_document)
                                                    <a
                                                        href="{{ route('admin.seller-applications.document', [$application, 'business-permit']) }}">
                                                        View Business Permit
                                                    </a>
                                                @else
                                                    <span>Business permit unavailable</span>
                                                @endif

                                            </div>
                                        @else
                                            <p>
                                                <strong>Store Category:</strong>
                                                Reseller Store
                                            </p>

                                            <p>
                                                No Official Store verification documents required.
                                            </p>
                                        @endif

                                        @if ($application->rejection_reason)
                                            <hr style="border: 0; border-top: 1px solid #eadbd5; margin: 12px 0;">

                                            <strong>Rejection Reason</strong>
                                            <p>{{ $application->rejection_reason }}</p>
                                        @endif

                                        @if ($application->reviewer)
                                            <p>
                                                <strong>Reviewed By:</strong>
                                                {{ $application->reviewer->name }}
                                            </p>
                                        @endif

                                        @if ($application->reviewed_at)
                                            <p>
                                                <strong>Reviewed At:</strong>
                                                {{ $application->reviewed_at->format('d M Y, H:i') }}
                                            </p>
                                        @endif

                                    </div>
                                </details>
                            </td>

                            {{-- SUBMITTED --}}
                            <td>
                                {{ $application->created_at?->format('d M Y') }}
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="admin-status {{ $application->status }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>

                            {{-- ACTION --}}
                            <td>
                                @if ($application->status === 'pending')
                                    <div class="admin-actions">

                                        {{-- APPROVE --}}
                                        <form method="POST"
                                            action="{{ route('admin.seller-applications.approve', $application) }}"
                                            onsubmit="return confirm('Approve this seller application?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="admin-btn admin-btn-primary">
                                                Approve
                                            </button>
                                        </form>

                                        {{-- REJECT --}}
                                        <details>
                                            <summary class="admin-btn admin-btn-secondary"
                                                style="cursor: pointer; list-style: none;">
                                                Reject
                                            </summary>

                                            <form method="POST"
                                                action="{{ route('admin.seller-applications.reject', $application) }}"
                                                style="min-width: 220px; margin-top: 12px;">

                                                @csrf
                                                @method('PATCH')

                                                <label for="rejection_reason_{{ $application->id }}"
                                                    style="display: block; margin-bottom: 6px; font-size: 12px;">
                                                    Reason for rejection
                                                </label>

                                                <textarea id="rejection_reason_{{ $application->id }}" name="rejection_reason" rows="4" maxlength="2000" required
                                                    placeholder="Explain why this application is rejected..."
                                                    style="width: 100%; padding: 10px; border: 1px solid #eadbd5; border-radius: 8px; font: inherit; font-size: 12px;"></textarea>

                                                <button type="submit" class="admin-btn admin-btn-secondary"
                                                    style="margin-top: 8px;"
                                                    onclick="return confirm('Reject this application?')">
                                                    Confirm Rejection
                                                </button>

                                            </form>
                                        </details>

                                    </div>
                                @else
                                    <span class="admin-processed">
                                        Reviewed
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="admin-empty">
                                    No seller applications found.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="admin-pagination">
            {{ $applications->links() }}
        </div>

    </section>

@endsection
