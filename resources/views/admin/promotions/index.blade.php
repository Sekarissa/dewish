@extends('layouts.admin')

@section('title', 'Promotion Management')

@section('content')
    <div class="admin-promotion-page">

        <div class="admin-promotion-heading">
            <div>
                <span class="admin-promotion-eyebrow">DEWISH CAMPAIGNS</span>
                <h1>Promotion Management</h1>
                <p>Atur campaign dan jadwal promo resmi dari DEWISH.</p>
            </div>

            @if ($campaignCount < 5)
                <a href="{{ route('admin.promotions.create') }}" class="admin-promotion-primary">
                    + Create Campaign
                </a>
            @else
                <button class="admin-promotion-primary" disabled>
                    Campaign Limit Reached
                </button>
            @endif
        </div>

        @if (session('success'))
            <div class="admin-promotion-alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="admin-promotion-alert error">{{ session('error') }}</div>
        @endif

        <div class="admin-promotion-capacity">
            <div>
                <span>Campaign slots used</span>
                <strong>{{ $campaignCount }} / 5</strong>
            </div>

            <div class="admin-promotion-capacity-track">
                <div style="width: {{ min(100, ($campaignCount / 5) * 100) }}%"></div>
            </div>

            <small>{{ $remainingSlots }} slot tersedia untuk campaign baru.</small>
        </div>

        <form action="{{ route('admin.promotions.index') }}" method="GET" class="admin-promotion-filter">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search campaign...">

            <select name="status">
                <option value="">All Status</option>
                <option value="scheduled" @selected(request('status') === 'scheduled')>Scheduled</option>
                <option value="live" @selected(request('status') === 'live')>Live</option>
                <option value="ended" @selected(request('status') === 'ended')>Ended</option>
            </select>

            <button type="submit">Filter</button>
            <a href="{{ route('admin.promotions.index') }}">Reset</a>
        </form>

        <div class="admin-promotion-list">
            @forelse($campaigns as $campaign)
                <article class="admin-promotion-card">
                    <div class="admin-promotion-banner">
                        @if ($campaign->banner)
                            <img src="{{ asset('storage/' . $campaign->banner) }}" alt="{{ $campaign->name }}">
                        @else
                            <div class="admin-promotion-no-banner">
                                <span>DEWISH</span>
                                <strong>{{ $campaign->name }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="admin-promotion-info">
                        <div class="admin-promotion-card-top">
                            <h3>{{ $campaign->name }}</h3>

                            <span class="admin-promotion-status {{ $campaign->status }}">
                                {{ ucfirst($campaign->status) }}
                            </span>
                        </div>

                        <p>{{ $campaign->description ?: 'Tidak ada deskripsi campaign.' }}</p>

                        <div class="admin-promotion-dates">
                            <div>
                                <small>START DATE</small>
                                <strong>{{ $campaign->start_date->format('d M Y') }}</strong>
                            </div>

                            <span>→</span>

                            <div>
                                <small>END DATE</small>
                                <strong>{{ $campaign->end_date->format('d M Y') }}</strong>
                            </div>
                        </div>

                        <div class="admin-promotion-actions">
                            <a href="{{ route('admin.promotions.edit', $campaign) }}">
                                Edit Campaign
                            </a>

                            <form action="{{ route('admin.promotions.destroy', $campaign) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus campaign ini?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="admin-promotion-empty">
                    <h3>No campaigns yet</h3>
                    <p>Campaign DEWISH yang dibuat akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="admin-promotion-pagination">
            {{ $campaigns->links() }}
        </div>

    </div>
@endsection
