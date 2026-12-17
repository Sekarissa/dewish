@php
    $isEdit = isset($campaign);
@endphp

<div class="admin-promotion-form">

    <div class="admin-promotion-field">
        <label for="name">Campaign Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $campaign->name ?? '') }}"
            placeholder="Contoh: 11.11 Beauty Sale" maxlength="150" required>
        @error('name')
            <small class="admin-promotion-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="admin-promotion-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" placeholder="Ceritakan tentang campaign ini...">{{ old('description', $campaign->description ?? '') }}</textarea>
        @error('description')
            <small class="admin-promotion-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="admin-promotion-date-grid">
        <div class="admin-promotion-field">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date"
                value="{{ old('start_date', isset($campaign) ? $campaign->start_date->format('Y-m-d') : '') }}"
                required>
            @error('start_date')
                <small class="admin-promotion-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-promotion-field">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date"
                value="{{ old('end_date', isset($campaign) ? $campaign->end_date->format('Y-m-d') : '') }}" required>
            @error('end_date')
                <small class="admin-promotion-error">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="admin-promotion-field">
        <label for="banner">Campaign Banner</label>
        <input type="file" id="banner" name="banner" accept="image/png,image/jpeg,image/webp">
        <small>Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
        @error('banner')
            <small class="admin-promotion-error">{{ $message }}</small>
        @enderror

        @if ($isEdit && $campaign->banner)
            <div class="admin-promotion-current-banner">
                <img src="{{ asset('storage/' . $campaign->banner) }}" alt="Current banner">
                <label>
                    <input type="checkbox" name="remove_banner" value="1">
                    Remove current banner
                </label>
            </div>
        @endif
    </div>

    @error('campaign')
        <div class="admin-promotion-alert error">{{ $message }}</div>
    @enderror

    <div class="admin-promotion-form-actions">
        <a href="{{ route('admin.promotions.index') }}">Cancel</a>
        <button type="submit">
            {{ $isEdit ? 'Save Changes' : 'Create Campaign' }}
        </button>
    </div>

</div>
