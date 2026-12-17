@extends('layouts.admin')

@section('title', 'Add Ingredient')

@section('content')
    <div class="admin-ingredients-page">

        <div class="admin-ingredients-heading">
            <div>
                <a href="{{ route('admin.ingredients.index') }}" class="admin-ingredients-back">
                    ← Back to Ingredients
                </a>
                <span class="admin-ingredients-eyebrow">BEAUTY DATABASE</span>
                <h1>Add New Ingredient</h1>
                <p>Tambahkan kandungan baru ke database DEWISH.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="admin-ingredients-alert error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.ingredients.store') }}" method="POST" enctype="multipart/form-data"
            class="admin-ingredients-form">
            @csrf

            <div class="admin-ingredients-panel">
                <div class="admin-ingredients-panel-heading">
                    <div>
                        <h2>Ingredient Information</h2>
                        <p>Isi informasi utama bahan kandungan.</p>
                    </div>
                </div>

                <div class="admin-ingredients-field">
                    <label for="name">Ingredient Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        placeholder="Example: Niacinamide" required>
                </div>

                <div class="admin-ingredients-field">
                    <label for="image">Ingredient Image</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="admin-ingredients-field">
                    <label for="benefits">Benefits & Description</label>
                    <textarea id="benefits" name="benefits" rows="7" placeholder="Jelaskan manfaat dan karakteristik ingredient..."
                        required>{{ old('benefits') }}</textarea>
                </div>
            </div>

            <div class="admin-ingredients-form-actions">
                <a href="{{ route('admin.ingredients.index') }}">Cancel</a>
                <button type="submit">Save Ingredient</button>
            </div>
        </form>
    </div>
@endsection
