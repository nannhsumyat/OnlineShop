@extends('layouts.front')

@section('content')
<div class="auth-shell">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">
                <div class="auth-card">
                    <div class="row g-0">
                        <div class="col-12 col-lg-7">
                            <div class="auth-card-body">
                                <div class="auth-brand" aria-hidden="true">
                                    <i class="bi bi-bag-heart-fill"></i>
                                </div>

                                <div class="auth-header">
                                    <span class="auth-eyebrow">Welcome back</span>
                                    <h1 class="auth-title">{{ __('Log in to your account') }}</h1>
                                    <p class="auth-subtitle">Sign in to continue shopping, manage your cart, and keep track of your orders.</p>
                                </div>

                                <form method="POST" action="{{ route('login') }}" class="auth-form">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@example.com">

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">{{ __('Password') }}</label>
                                        <div class="auth-password-wrap">
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">
                                            <button type="button" class="auth-password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </button>
                                        </div>

                                        @error('password')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="auth-meta-row">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="remember">
                                                {{ __('Remember Me') }}
                                            </label>
                                        </div>

                                        @if (Route::has('password.request'))
                                            <a class="auth-link" href="{{ route('password.request') }}">
                                                {{ __('Forgot Your Password?') }}
                                            </a>
                                        @endif
                                    </div>

                                    <button type="submit" class="auth-submit">
                                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                        <span>{{ __('Sign In') }}</span>
                                    </button>
                                </form>

                                <div class="auth-footer">
                                    <p>Don't have an account? <a class="auth-link" href="{{ route('register') }}">Create one</a></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-5">
                            <div class="auth-side">
                                <p class="auth-eyebrow mb-2">Online Shop</p>
                                <h2 class="auth-side-title">A better shopping experience, every time.</h2>
                                <p class="auth-side-text">Your account gives you a faster checkout and a smoother way to shop for the products you love.</p>
                                <ul class="auth-perks">
                                    <li>
                                        <i class="bi bi-bag-check" aria-hidden="true"></i>
                                        <span>Save time with a quicker checkout experience.</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Keep your cart ready whenever you come back.</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                                        <span>Shop with confidence on a secure platform.</span>
                                    </li>
                                </ul>
                                <div class="auth-note">
                                    <i class="bi bi-lock" aria-hidden="true"></i>
                                    <span>Your sign-in details are kept secure and private.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var targetId = button.getAttribute('data-password-toggle');
                var input = document.getElementById(targetId);
                if (!input) return;

                var isHidden = input.getAttribute('type') === 'password';
                input.setAttribute('type', isHidden ? 'text' : 'password');
                button.setAttribute('aria-pressed', String(isHidden));
                button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

                var icon = button.querySelector('i');
                if (icon) {
                    icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                }
            });
        });
    });
</script>
@endsection
