@extends('layouts.admin')

@section('title', 'Edit Campaign')

@section('content')
    <div class="admin-promotion-page">
        <div class="admin-promotion-heading">
            <div>
                <span class="admin-promotion-eyebrow">DEWISH CAMPAIGNS</span>
                <h1>Edit Campaign</h1>
                <p>Perbarui informasi dan jadwal campaign.</p>
            </div>
        </div>

        <div class="admin-promotion-form-card">
            <form action="{{ route('admin.promotions.update', $campaign) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.promotions._form')
            </form>
        </div>
    </div>
@endsection
