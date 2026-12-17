<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin — DEWISH')</title>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>

<body>

    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span>DEWISH</span>
            <small>ADMINISTRATION</small>
        </a>

        <div class="sidebar-section-label">OVERVIEW</div>

        <nav class="admin-nav">

            <a href="{{ route('admin.dashboard') }}"
                class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

        </nav>

        <div class="sidebar-section-label">MARKETPLACE</div>

        <nav class="admin-nav">

            <a href="{{ route('admin.seller-applications.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.seller-applications.*') ? 'active' : '' }}">
                <span class="nav-icon">♙</span>
                Seller Applications
            </a>

            <a href="{{ route('admin.stores.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
                <span class="nav-icon">♡</span>
                Store Management
            </a>

            <a href="{{ route('admin.products.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="nav-icon">✧</span>
                Product Management
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                Order Monitoring
            </a>

            <a href="{{ route('admin.ingredients.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.ingredients.*') ? 'active' : '' }}">
                <span class="nav-icon">❀</span>
                Ingredients
            </a>

            <a href="{{ route('admin.vouchers.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">
                <span class="nav-icon">✧</span>
                Vouchers
            </a>

        </nav>

        <div class="sidebar-section-label">CUSTOMER & MARKETING</div>

        <nav class="admin-nav">

            <a href="{{ route('admin.reports.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span class="nav-icon">📊</span>
                Reports & Customer Service
            </a>


        </nav>

        <div class="sidebar-section-label">SYSTEM</div>

        <div class="sidebar-bottom">
            <span>DEWISH MARKETPLACE</span>
            <small>Admin Panel</small>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <div class="admin-eyebrow">DEWISH MANAGEMENT</div>
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="admin-account">
                <span class="admin-avatar">A</span>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator</small>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <div class="admin-content">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>

</html>
