@extends('layouts.app')

@section('content')
    <div class="dew-login-page">

        <div class="login-orb login-orb-one"></div>
        <div class="login-orb login-orb-two"></div>
        <div class="login-orb login-orb-three"></div>

        <div class="login-decoration decoration-star">✳</div>
        <div class="login-decoration decoration-flower">✿</div>
        <div class="login-decoration decoration-heart">♡</div>
        <div class="login-decoration decoration-sparkle">✧</div>

        <a href="{{ route('home') }}" class="login-back-home">
            <span>←</span> Back to exploring
        </a>

        <div class="dew-login-layout">

            <div class="login-editorial">

                <div class="login-editorial-top">
                    <span class="editorial-label">
                        ✦ YOUR BEAUTY JOURNEY STARTS HERE
                    </span>
                </div>

                <div class="login-editorial-content">
                    <p class="editorial-pretitle">A little beauty, a lot of confidence.</p>

                    <h1>
                        Hello,<br>
                        <span>beauty</span><br>
                        bestie!
                    </h1>

                    <p class="editorial-description">
                        Your favorite beauty finds, lovely discoveries,
                        and little treats are waiting for you.
                    </p>

                    <div class="editorial-sticker">
                        <span class="sticker-flower">✿</span>
                        <span>LOOK GOOD.<br>FEEL LOVELY.</span>
                    </div>
                </div>

                <div class="login-editorial-bottom">
                    <span>♡ MADE FOR YOUR BEAUTY MOMENTS</span>
                    <span>DEWISH © 2026</span>
                </div>

            </div>

            <div class="dew-login-card">

                <div class="login-card-decoration">✧</div>

                <div class="login-card-heading">
                    <a href="{{ route('home') }}" class="login-brand">
                        <img src="{{ asset('images/dewish-logo.png') }}" alt="DEWISH">
                    </a>

                    <span class="login-welcome-label">WELCOME BACK, LOVELY!</span>

                    <h2>Let's get <em>glowing.</em></h2>

                    <p>Sign in to continue your beauty journey.</p>
                </div>

                @if (session('status'))
                    <div class="login-status-message">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="login-error-message">
                        {{ $errors->first() }}
                    </div>
                @endif


                <form method="POST" action="{{ route('login.submit') }}" class="dew-login-form">
                    @csrf

                    <div class="login-field">
                        <label for="login-email">Email Address</label>
                        <input type="email" id="login-email" name="email" value="{{ old('email') }}"
                            placeholder="you@example.com" autocomplete="email" required>
                    </div>

                    <div class="login-field">
                        <label for="login-password">Password</label>

                        <div class="password-input-wrap">
                            <input type="password" id="login-password" name="password" placeholder="Enter your password"
                                autocomplete="current-password" required>

                            <button type="button" class="password-toggle" data-password-toggle="login-password"
                                aria-label="Show password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="login-form-options">
                        <label class="login-remember">
                            <input type="checkbox" name="remember" value="1">
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="login-submit-btn">
                        Sign In <span>✧</span>
                    </button>
                </form>


                <div class="login-divider">
                    <span></span>
                    <p>OR</p>
                    <span></span>
                </div>

                <a href="{{ route('home') }}" class="login-guest-btn">
                    <span>♡</span>
                    Explore as Guest
                    <span class="guest-arrow">→</span>
                </a>

                @if (Route::has('register'))
                    <p class="login-register-text">
                        New to DEWISH?
                        <a href="{{ route('register') }}">Create an account</a>
                    </p>
                @endif

                <div class="login-card-footer">
                    <span>✿</span>
                    A LITTLE LOVE FOR YOURSELF.
                    <span>✿</span>
                </div>

            </div>

        </div>

    </div>
@endsection
