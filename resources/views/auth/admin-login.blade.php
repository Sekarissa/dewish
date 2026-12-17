<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — DEWISH</title>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body class="admin-login-page">

    <main class="admin-login-card">

        <div class="admin-login-brand">
            <h1>DEWISH</h1>
            <span>ADMINISTRATION</span>
        </div>

        <div class="admin-login-heading">
            <h2>Welcome Back</h2>
            <p>Sign in to manage your beauty marketplace.</p>
        </div>

        @if (session('success'))
            <div class="admin-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="admin-login-group">
                <label for="email">Email Address</label>

                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    placeholder="Enter admin email" autocomplete="username" required autofocus>
            </div>

            <div class="admin-login-group">
                <label for="password">Password</label>

                <input type="password" id="password" name="password" placeholder="Enter password"
                    autocomplete="current-password" required>
            </div>

            <button type="submit" class="admin-login-button">
                Sign In to Admin Panel
            </button>
        </form>

        <a href="{{ route('home') }}" class="admin-login-back">
            ← Back to DEWISH
        </a>

        <div class="admin-login-footer">
            DEWISH ADMINISTRATION PANEL
        </div>

    </main>
    <script src="{{ asset('js/script.js') }}" defer></script>
</body>

</html>
