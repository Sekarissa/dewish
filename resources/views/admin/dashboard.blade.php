@extends('layouts.admin')

@section('title', 'Dashboard — DEWISH')
@section('page-title', 'Dashboard')

@section('content')

    <section class="admin-welcome">
        <h2>Welcome to DEWISH Admin.</h2>
        <p>Manage your beauty marketplace from one place.</p>
    </section>

    <h2 class="admin-section-title">Marketplace Overview</h2>

    <section class="admin-stats">

        <div class="admin-stat-card">
            <span>Customers</span>
            <h3>{{ $stats['users'] }}</h3>
        </div>

        <div class="admin-stat-card">
            <span>Sellers</span>
            <h3>{{ $stats['sellers'] }}</h3>
        </div>

        <div class="admin-stat-card">
            <span>Stores</span>
            <h3>{{ $stats['stores'] }}</h3>
        </div>

        <div class="admin-stat-card">
            <span>Products</span>
            <h3>{{ $stats['products'] }}</h3>
        </div>

        <div class="admin-stat-card">
            <span>Orders</span>
            <h3>{{ $stats['orders'] }}</h3>
        </div>

        <div class="admin-stat-card">
            <span>Seller Applications</span>
            <h3>{{ $stats['applications'] }}</h3>
        </div>

    </section>

@endsection
