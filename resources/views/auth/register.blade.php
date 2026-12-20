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
                                    <i class="bi bi-person-plus-fill"></i>
                                </div>

                                <div class="auth-header">
                                    <span class="auth-eyebrow">Join Online Shop</span>
                                    <h1 class="auth-title">{{ __('Create your account') }}</h1>
                                    <p class="auth-subtitle">Set up your account to start shopping and enjoy a smooth, secure checkout experience.</p>
                                </div>

                                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="auth-form">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="name" class="form-label">{{ __('Name') }}</label>
                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Your full name">

                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">{{ __('Phone') }}</label>
                                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone" placeholder="Your phone number">

                                        @error('phone')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="profile" class="form-label">{{ __('Profile Photo') }}</label>
                                        <input id="profile" type="file" accept="image/*" class="form-control @error('profile') is-invalid @enderror" name="profile" required autocomplete="profile">
                                        <span class="auth-file-hint">Upload a clear photo for your profile (image file).</span>

                                        @error('profile')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">{{ __('Password') }}</label>
                                        <div class="auth-password-wrap">
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Create a password">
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

                                    <div class="mb-4">
                                        <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                        <div class="auth-password-wrap">
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password">
                                            <button type="button" class="auth-password-toggle" data-password-toggle="password-confirm" aria-label="Show password" aria-pressed="false">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <button type="submit" class="auth-submit">
                                        <i class="bi bi-person-check" aria-hidden="true"></i>
                                        <span>{{ __('Create Account') }}</span>
                                    </button>
                                </form>

                                <div class="auth-footer">
                                    <p>Already have an account? <a class="auth-link" href="{{ route('login') }}">Log in</a></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-5">
                            <div class="auth-side">
                                <p class="auth-eyebrow mb-2">Why create an account?</p>
                                <h2 class="auth-side-title">Everything you need for easy shopping.</h2>
                                <p class="auth-side-text">Create an account in a minute and enjoy a more personal, convenient shopping experience.</p>
                                <ul class="auth-perks">
                                    <li>
                                        <i class="bi bi-lightning-charge" aria-hidden="true"></i>
                                        <span>Faster checkout with your details ready.</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                        <span>A more personal shopping experience.</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                                        <span>Secure account access for your orders and cart.</span>
                                    </li>
                                </ul>
                                <div class="auth-note">
                                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                                    <span>By creating an account, you can sign in anytime to continue where you left off.</span>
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
