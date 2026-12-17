@extends('layouts.app')

@section('title', 'Edit Voucher — DEWISH')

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
                    <h1>Edit Voucher</h1>
                    <p>Update {{ $voucher->code }} voucher details.</p>
                </div>
            </div>

            <div class="sv-form-card">
                <form action="{{ route('seller.vouchers.update', $voucher) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('vouchers._form', ['backRoute' => route('seller.vouchers.index')])
                </form>
            </div>
        </div>
    </div>
@endsection
