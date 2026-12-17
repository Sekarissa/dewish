@extends('layouts.admin')

@section('title', 'Ingredients Management')

@section('content')
    <div class="admin-ingredients-page">

        <div class="admin-ingredients-heading">
            <div>
                <span class="admin-ingredients-eyebrow">BEAUTY DATABASE</span>
                <h1>Ingredients Management</h1>
                <p>Kelola informasi kandungan dan manfaat bahan skincare.</p>
            </div>

            <a href="{{ route('admin.ingredients.create') }}" class="admin-ingredients-primary">
                + Add Ingredient
            </a>
        </div>

        @if (session('success'))
            <div class="admin-ingredients-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="admin-ingredients-alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="admin-ingredients-panel">
            <div class="admin-ingredients-panel-heading">
                <div>
                    <h2>All Ingredients</h2>
                    <p>{{ $ingredients->total() }} ingredients registered</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.ingredients.index') }}" class="admin-ingredients-search">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search ingredient name or benefits...">

                <button type="submit">Search</button>

                @if (request('search'))
                    <a href="{{ route('admin.ingredients.index') }}">Reset</a>
                @endif
            </form>

            <div class="admin-ingredients-list">
                @forelse($ingredients as $ingredient)
                    <article class="admin-ingredient-card">

                        <div class="admin-ingredient-image">
                            @if ($ingredient->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($ingredient->image, ['http://', 'https://']) ? $ingredient->image : asset('storage/' . $ingredient->image) }}"
                                    alt="{{ $ingredient->name }}">
                            @else
                                <span>♡</span>
                            @endif
                        </div>

                        <div class="admin-ingredient-info">
                            <h3>{{ $ingredient->name }}</h3>
                            <span>{{ $ingredient->slug }}</span>
                            <p>{{ \Illuminate\Support\Str::limit($ingredient->benefits, 150) }}</p>
                        </div>

                        <div class="admin-ingredient-actions">
                            <a href="{{ route('admin.ingredients.edit', $ingredient) }}" class="admin-ingredient-edit">
                                Edit
                            </a>

                            <form action="{{ route('admin.ingredients.destroy', $ingredient) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ingredient ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="admin-ingredient-delete">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </article>
                @empty
                    <div class="admin-ingredients-empty">
                        <span>♡</span>
                        <h3>No ingredients found</h3>
                        <p>Belum ada data ingredient atau pencarian tidak menemukan hasil.</p>
                    </div>
                @endforelse
            </div>

            <div class="admin-ingredients-pagination">
                {{ $ingredients->links() }}
            </div>
        </div>
    </div>
@endsection
