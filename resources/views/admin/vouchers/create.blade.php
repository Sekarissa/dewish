@extends('layouts.admin')

@section('title', 'Create Voucher')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-vouchers.css') }}">
@endpush

@section('content')
    <div class="voucher-page">
        <div class="voucher-heading">
            <div>
                <span class="voucher-eyebrow">DEWISH OFFERS</span>
                <h1>Create Voucher</h1>
                <p>Create a global voucher for DEWISH customers.</p>
            </div>
        </div>

        <div class="voucher-form-card">
            <form action="{{ route('admin.vouchers.store') }}" method="POST">
                @csrf
                @include('vouchers._form', ['backRoute' => route('admin.vouchers.index')])
            </form>
        </div>
    </div>
@endsection
