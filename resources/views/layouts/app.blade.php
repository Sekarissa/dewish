<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DEWISH — Beauty Marketplace')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/support.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ingredients.css') }}">
    @stack('styles')
</head>

<body>

    @yield('content')

    {{-- DEWISH LOGIN MODAL --}}
    <div class="dew-login-modal" id="dewLoginModal">
        <div class="dew-login-overlay" data-close-login-modal></div>

        <div class="dew-login-content">
            <button type="button" class="dew-login-close" data-close-login-modal>
                &times;
            </button>

            <span class="dew-login-eyebrow">A LITTLE REMINDER</span>

            <h2>Wait, beauty bestie!</h2>

            <p id="dewLoginModalMessage">
                Sign in first to enjoy your beauty shopping experience.
            </p>

            <a href="{{ route('login') }}" class="dew-login-button">
                SIGN IN
            </a>

            <span class="dew-login-register">
                New to DEWISH?
                <a href="{{ route('register') }}">Create an account</a>
            </span>
        </div>
    </div>
    <script>
        window.DEWISH_USER_ID = @json(auth()->id());
    </script>
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>
