@extends('layouts.admin')

@section('title', 'Edit Voucher')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-vouchers.css') }}">
@endpush

@section('content')
    <div class="voucher-page">
        <div class="voucher-heading">
            <div>
                <span class="voucher-eyebrow">DEWISH OFFERS</span>
                <h1>Edit Voucher</h1>
                <p>Update {{ $voucher->code }} voucher details.</p>
            </div>
        </div>

        <div class="voucher-form-card">
            <form action="{{ route('admin.vouchers.update', $voucher) }}" method="POST">
                @csrf
                @method('PUT')
                @include('vouchers._form', ['backRoute' => route('admin.vouchers.index')])
            </form>
        </div>
    </div>
@endsection
