@extends('layouts.app')

@section('title', 'Categories — DEWISH')

@section('content')
    @include('partials.navbar')


    <section class="editorial-hero category-hero">
        <div class="editorial-copy">
            <span class="eyebrow">A WORLD OF BEAUTY</span>
            <h1>Pick your<br><em>pretty thing.</em></h1>
            <p>Skincare days, makeup moods, and everything in between. There's a little something for every version of you.
            </p>
            <a href="#categoryCollection" class="editorial-link">FIND YOUR CATEGORY ↗</a>
        </div>
        <div class="editorial-visual">
            <img src="https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=1000" alt="Beauty collection">
            <span class="editorial-sticker">BEAUTY<br>IN EVERY<br>MOOD</span>
            <span class="editorial-number">02 / DISCOVER</span>
        </div>
    </section>


    <main class="inner-page">

        <section class="category-page-section">
            <div class="catalog-heading">
                <div>
                    <span class="eyebrow">THE BEAUTY UNIVERSE</span>
                    <h2>Explore categories</h2>
                </div>
                <span class="result-count">06 CATEGORIES</span>
            </div>

            <div class="category-page-grid">
                @php
                    $categories = [
                        [
                            'name' => 'Skincare',
                            'desc' => 'Your everyday skin essentials.',
                            'count' => '01',
                            'image' => 'photo-1608248543803-ba4f8c70ae0b',
                            'color' => 'pink',
                        ],
                        [
                            'name' => 'Makeup',
                            'desc' => 'A little color, a lot of confidence.',
                            'count' => '02',
                            'image' => 'photo-1522335789203-aabd1fc54bc9',
                            'color' => 'cream',
                        ],
                        [
                            'name' => 'Bodycare',
                            'desc' => 'Care from head to toe.',
                            'count' => '03',
                            'image' => 'photo-1608571423902-eed4a5ad8108',
                            'color' => 'mocha',
                        ],
                        [
                            'name' => 'Haircare',
                            'desc' => 'Good hair days start here.',
                            'count' => '04',
                            'image' => 'photo-1620916566398-39f1143ab7be',
                            'color' => 'pink',
                        ],
                        [
                            'name' => 'Fragrance',
                            'desc' => 'Find a scent that feels like you.',
                            'count' => '05',
                            'image' => 'photo-1594035910387-fea47794261f',
                            'color' => 'cream',
                        ],
                        [
                            'name' => 'Beauty Tools',
                            'desc' => 'Your beauty routine, upgraded.',
                            'count' => '06',
                            'image' => 'photo-1512496015851-a90fb38ba796',
                            'color' => 'mocha',
                        ],
                    ];
                @endphp

                @foreach ($categories as $category)
                    <a class="category-feature {{ $category['color'] }}"
                        href="{{ route('categories', ['category' => strtolower($category['name'])]) }}">
                        <div class="category-feature-image">
                            <img src="https://images.unsplash.com/{{ $category['image'] }}?auto=format&fit=crop&w=900&q=80"
                                alt="{{ $category['name'] }}">
                        </div>
                        <div class="category-feature-info">
                            <span>{{ $category['count'] }} / CATEGORY</span>
                            <h3>{{ $category['name'] }}</h3>
                            <p>{{ $category['desc'] }}</p>
                            <b>EXPLORE ↗</b>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    @include('partials.footer')
@endsection
