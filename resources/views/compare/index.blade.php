
@extends('layouts.app')

@section('title', 'Compare Products — DEWISH')

@section('content')
@include('partials.navbar')

<main class="customer-page">
    <div class="customer-heading">
        <span class="eyebrow">A LITTLE BEAUTY RESEARCH</span>
        <h1>Compare your <em>favorites.</em></h1>
        <p>Find the one that fits your beauty routine best.</p>
    </div>

    <div class="compare-toolbar">
        <span>You can compare up to 3 products.</span>
        <a href="{{ route('shop') }}">＋ Explore products</a>
    </div>

    <div id="compareContent" class="compare-content">
        <div class="account-empty">
            <span>✳</span>
            <h2>No products to compare yet.</h2>
            <p>Add products from the shop to see them side by side.</p>
            <a href="{{ route('shop') }}" class="primary-action">Explore products →</a>
        </div>
    </div>
</main>

@include('partials.footer')
@endsection
