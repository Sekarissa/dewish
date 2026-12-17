@extends('layouts.app')

@section('content')
    <div class="dew-login-page register-page">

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
                        ✦ A LITTLE SPACE FOR YOUR BEAUTY JOURNEY
                    </span>
                </div>

                <div class="login-editorial-content">

                    <p class="editorial-pretitle">
                        Your beauty story starts here.
                    </p>

                    <h1>
                        Join the<br>
                        beauty<br>
                        <span>club!</span>
                    </h1>

                    <p class="editorial-description">
                        Discover your favorites, find new beauty loves,
                        and enjoy every little treat with DEWISH.
                    </p>

                    <div class="editorial-sticker">
                        <span class="sticker-flower">✿</span>
                        <span>BEAUTY<br>LOOKS GOOD<br>ON YOU.</span>
                    </div>

                </div>

                <div class="login-editorial-bottom">
                    <span>♡ MADE FOR YOUR BEAUTY MOMENTS</span>
                    <span>DEWISH © 2026</span>
                </div>

            </div>


            <div class="dew-login-card register-card">

                <div class="login-card-decoration">✧</div>

                <div class="login-card-heading">

                    <a href="{{ route('home') }}" class="login-brand">
                        <img src="{{ asset('images/dewish-logo.png') }}" alt="DEWISH">
                    </a>

                    <span class="login-welcome-label">
                        HELLO, NEW BEAUTY BESTIE!
                    </span>

                    <h2>
                        Create your <em>account.</em>
                    </h2>

                    <p>
                        Just a few details and you're ready to glow.
                    </p>

                </div>


                @if ($errors->any())
                    <div class="login-error-message">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif


                <form method="POST" action="{{ route('register.submit') }}" class="dew-login-form">

                    @csrf

                    <div class="login-field">
                        <label for="register-name">Full Name</label>

                        <input type="text" id="register-name" name="name" value="{{ old('name') }}"
                            placeholder="Your lovely name" autocomplete="name" required>
                    </div>


                    <div class="login-field">
                        <label for="register-email">Email Address</label>

                        <input type="email" id="register-email" name="email" value="{{ old('email') }}"
                            placeholder="you@example.com" autocomplete="email" required>
                    </div>


                    <div class="login-field">
                        <label for="register-password">Password</label>

                        <div class="password-input-wrap">
                            <input type="password" id="register-password" name="password" placeholder="Minimum 8 characters"
                                autocomplete="new-password" minlength="8" required>

                            <button type="button" class="password-toggle" data-password-toggle="register-password"
                                aria-label="Show password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>


                    <div class="login-field">
                        <label for="register-password-confirmation">
                            Confirm Password
                        </label>

                        <div class="password-input-wrap">
                            <input type="password" id="register-password-confirmation" name="password_confirmation"
                                placeholder="Enter your password again" autocomplete="new-password" required>

                            <button type="button" class="password-toggle"
                                data-password-toggle="register-password-confirmation" aria-label="Show password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>


                    <button type="submit" class="login-submit-btn">
                        Create My Account <span>✧</span>
                    </button>

                </form>


                <div class="login-register">
                    Already have an account?
                    <a href="{{ route('login') }}">Sign in</a>
                </div>

                <a href="{{ route('home') }}" class="login-guest-btn">
                    Explore as Guest
                </a>

            </div>

        </div>

    </div>
@endsection
