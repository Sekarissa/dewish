@extends('layouts.admin')

@section('title', 'Create Campaign')

@section('content')
    <div class="admin-promotion-page">
        <div class="admin-promotion-heading">
            <div>
                <span class="admin-promotion-eyebrow">DEWISH CAMPAIGNS</span>
                <h1>Create Campaign</h1>
                <p>Buat jadwal campaign baru untuk DEWISH.</p>
            </div>
        </div>

        <div class="admin-promotion-form-card">
            <form action="{{ route('admin.promotions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.promotions._form')
            </form>
        </div>
    </div>
@endsection
