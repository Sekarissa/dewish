@extends('layouts.admin')

@section('title', 'Edit Ingredient')

@section('content')
    <div class="admin-ingredients-page">

        <div class="admin-ingredients-heading">
            <div>
                <a href="{{ route('admin.ingredients.index') }}" class="admin-ingredients-back">
                    ← Back to Ingredients
                </a>
                <span class="admin-ingredients-eyebrow">BEAUTY DATABASE</span>
                <h1>Edit Ingredient</h1>
                <p>Perbarui informasi {{ $ingredient->name }}.</p>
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

        <form action="{{ route('admin.ingredients.update', $ingredient) }}" method="POST" enctype="multipart/form-data"
            class="admin-ingredients-form">
            @csrf
            @method('PUT')

            <div class="admin-ingredients-panel">
                <div class="admin-ingredients-panel-heading">
                    <div>
                        <h2>Ingredient Information</h2>
                        <p>Perbarui nama, gambar, dan manfaat kandungan.</p>
                    </div>
                </div>

                <div class="admin-ingredients-field">
                    <label for="name">Ingredient Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $ingredient->name) }}"
                        required>
                </div>

                <div class="admin-ingredients-field">
                    <label>Current Image</label>

                    @if ($ingredient->image)
                        <div class="admin-ingredient-current-image">
                            <img src="{{ \Illuminate\Support\Str::startsWith($ingredient->image, ['http://', 'https://']) ? $ingredient->image : asset('storage/' . $ingredient->image) }}"
                                alt="{{ $ingredient->name }}">
                        </div>
                    @else
                        <p class="admin-ingredients-muted">Belum ada gambar.</p>
                    @endif

                    <label for="image">Replace Image</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    <small>Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>

                <div class="admin-ingredients-field">
                    <label for="benefits">Benefits & Description</label>
                    <textarea id="benefits" name="benefits" rows="7" required>{{ old('benefits', $ingredient->benefits) }}</textarea>
                </div>
            </div>

            <div class="admin-ingredients-form-actions">
                <a href="{{ route('admin.ingredients.index') }}">Cancel</a>
                <button type="submit">Update Ingredient</button>
            </div>
        </form>
    </div>
@endsection
