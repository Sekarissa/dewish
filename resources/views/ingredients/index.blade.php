@extends('layouts.app')

@section('title', 'Beauty Ingredients — DEWISH')

@section('content')
    @include('partials.navbar')

    <section class="ingredient-hero">
        <span>THE DEWISH BEAUTY DICTIONARY</span>

        <h1>
            Get to know your <em>ingredients.</em>
        </h1>

        <p>
            Discover what's inside your beauty products.
            Learn about ingredients and understand what they do for your skin.
        </p>

        <span class="ingredient-hero-flower" aria-hidden="true">✳</span>
    </section>

    <section class="ingredient-public-page">

        {{-- INGREDIENT LIST --}}
        <div id="ingredientsListView">

            <div class="ingredient-public-heading">
                <div>
                    <span>EXPLORE THE GOOD STUFF</span>
                    <h2>Ingredient library</h2>
                </div>

                <span class="ingredient-total">
                    {{ str_pad($ingredients->count(), 2, '0', STR_PAD_LEFT) }}
                    INGREDIENTS
                </span>
            </div>

            {{-- SEARCH --}}
            <div class="ingredient-search">
                <span>⌕</span>

                <input type="search" id="ingredientSearch" placeholder="Search ingredients, e.g. Niacinamide..."
                    autocomplete="off">

                <span class="ingredient-search-caption">SEARCH</span>
            </div>

            {{-- INGREDIENT CARDS --}}
            <div class="ingredient-public-grid" id="ingredientGrid">

                @forelse ($ingredients as $ingredient)
                    <article class="ingredient-public-card" data-name="{{ strtolower($ingredient->name) }}"
                        data-benefits="{{ strtolower($ingredient->benefits ?? '') }}">
                        <button type="button" class="ingredient-card-button" data-name="{{ $ingredient->name }}"
                            data-description="{{ $ingredient->benefits ?? 'Description for this ingredient is coming soon.' }}"
                            data-number="{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}">
                            <div class="ingredient-card-image">
                                @if ($ingredient->image)
                                    <img src="{{ asset('storage/' . $ingredient->image) }}" alt="{{ $ingredient->name }}"
                                        loading="lazy">
                                @else
                                    <span class="ingredient-hero-flower" aria-hidden="true">✳</span>
                                @endif

                                <span class="ingredient-card-number">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <span class="ingredient-card-open">↗</span>
                            </div>

                            <div class="ingredient-card-info">
                                <span>INGREDIENT SPOTLIGHT</span>

                                <h3>{{ $ingredient->name }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($ingredient->benefits ?? 'Discover what this ingredient does for your skin.', 100) }}
                                </p>

                                <b>READ MORE ↗</b>
                            </div>
                        </button>
                    </article>
                @empty
                    <div class="ingredient-no-result">
                        <h3>No ingredients yet</h3>
                        <p>Our beauty dictionary is still growing. Check back soon!</p>
                    </div>
                @endforelse

            </div>

            <div id="noIngredients" class="ingredient-no-result" hidden>
                No ingredients found. Try another keyword.
            </div>

        </div>

        {{-- INGREDIENT DETAIL --}}
        <div id="ingredientDetailView" class="ingredient-detail-view" hidden>

            <button type="button" id="backToIngredients" class="ingredient-back-button">
                <span>←</span>
                Back to Ingredients
            </button>

            <div class="ingredient-detail-content">

                <span class="ingredient-detail-number" id="detailNumber"></span>

                <span class="eyebrow">THE BEAUTY DICTIONARY</span>

                <h1 id="detailName"></h1>

                <div class="ingredient-detail-divider">
                    <span>✳</span>
                </div>

                <span class="ingredient-detail-label">
                    A LITTLE INGREDIENT KNOWLEDGE
                </span>

                <p id="detailDescription"></p>

                <div class="ingredient-detail-footer">
                    <span>DEWISH</span>
                    <span>Beauty begins with knowing. ♡</span>
                </div>

            </div>
        </div>

    </section>

    @include('partials.footer')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('ingredientSearch');
            const cards = document.querySelectorAll('.ingredient-public-card');
            const empty = document.getElementById('noIngredients');

            const listView = document.getElementById('ingredientsListView');
            const detailView = document.getElementById('ingredientDetailView');
            const backButton = document.getElementById('backToIngredients');

            const detailName = document.getElementById('detailName');
            const detailDescription = document.getElementById('detailDescription');
            const detailNumber = document.getElementById('detailNumber');

            // SEARCH INGREDIENTS
            if (search) {
                search.addEventListener('input', function() {
                    const keyword = this.value.toLowerCase().trim();
                    let visibleCount = 0;

                    cards.forEach(function(card) {
                        const name = card.dataset.name || '';
                        const benefits = card.dataset.benefits || '';

                        const matched =
                            name.includes(keyword) ||
                            benefits.includes(keyword);

                        card.hidden = !matched;

                        if (matched) {
                            visibleCount++;
                        }
                    });

                    empty.hidden = visibleCount !== 0;
                });
            }

            // OPEN INGREDIENT DETAIL
            document.querySelectorAll('.ingredient-card-button').forEach(function(button) {
                button.addEventListener('click', function() {
                    detailName.textContent = this.dataset.name || '';
                    detailDescription.textContent =
                        this.dataset.description ||
                        'Description for this ingredient is coming soon.';
                    detailNumber.textContent = this.dataset.number || '';

                    listView.hidden = true;
                    detailView.hidden = false;

                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            });

            // BACK TO INGREDIENT LIST
            backButton.addEventListener('click', function() {
                detailView.hidden = true;
                listView.hidden = false;

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
@endpush
