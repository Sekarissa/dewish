@extends('layouts.app')

@section('title', 'Create Voucher — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-vouchers.css') }}">
@endpush

@section('content')
    <div class="seller-dashboard">
        @include('seller.partials.navbar')

        <div class="seller-vouchers-page">
            <div class="seller-vouchers-heading">
                <div>
                    <span>SELLER CENTER</span>
                    <h1>Create Voucher</h1>
                    <p>Create a new offer for {{ $store->name }} customers.</p>
                </div>
            </div>

            <div class="sv-form-card">
                <form action="{{ route('seller.vouchers.store') }}" method="POST">
                    @csrf
                    @include('vouchers._form', ['backRoute' => route('seller.vouchers.index')])
                </form>
            </div>
        </div>
    </div>
@endsection
