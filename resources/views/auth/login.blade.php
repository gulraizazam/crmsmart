@extends('layouts.auth_login')
@section('title', 'Login')
@section('content')

<div class="sneat-auth">
    <canvas class="auth-silk" id="auth-silk" aria-hidden="true"></canvas>
    <div class="auth-drops" aria-hidden="true">
        <span class="auth-drop"></span>
        <span class="auth-drop"></span>
        <span class="auth-drop"></span>
        <span class="auth-drop"></span>
        <span class="auth-drop"></span>
    </div>

    <main class="sneat-auth-card">
        <div class="sneat-auth-brand">
            <img class="sneat-auth-brand-img" src="{{ asset('images/brand/veloxa-logo-transparent.png') }}?v=1" alt="Veloxa Aesthetics" width="786" height="154">
        </div>

        <div class="sneat-auth-header">
            <h1>Welcome back</h1>
            <p>Sign in to your account to continue</p>
        </div>

        <div class="login-alerts">
            @include('admin.partials.messages', ['message' => true])
        </div>

        <form class="sneat-login-form" novalidate="novalidate" id="kt_sign_in_form" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group fv-row">
                <label class="form-label" for="login-email">Email Address</label>
                <input class="form-input form-control" id="login-email" value="{{old('email')}}" type="text" name="email" autocomplete="username" inputmode="email" placeholder="Enter your email" />
            </div>

            <div class="form-group fv-row">
                <div class="password-header">
                    <label class="form-label" for="login-password">Password</label>
                    <a href="{{route('auth.password.reset')}}" class="forgot-link toggle-form">Forgot Password?</a>
                </div>
                <div class="password-toggle">
                    <input class="form-input form-control" id="login-password" value="{{old('password')}}" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" />
                    <button type="button" class="toggle-eye" onclick="togglePassword()" aria-label="Show password" aria-controls="login-password">
                        <svg id="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" id="kt_sign_in_submit" class="btn-login">
                <span class="btn-text">Sign In</span>
            </button>
        </form>

        <div class="login-footer">
            <p>&copy; {{ date('Y') }} Veloxa Aesthetics. All rights reserved.</p>
        </div>
    </main>
</div>

<script>
function togglePassword() {
    var input = document.getElementById('login-password');
    var eyeOpen = document.getElementById('eye-open');
    var eyeClosed = document.getElementById('eye-closed');
    var toggle = document.querySelector('.toggle-eye');
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.style.display = 'none';
        eyeClosed.style.display = 'block';
        if (toggle) {
            toggle.setAttribute('aria-label', 'Hide password');
        }
    } else {
        input.type = 'password';
        eyeOpen.style.display = 'block';
        eyeClosed.style.display = 'none';
        if (toggle) {
            toggle.setAttribute('aria-label', 'Show password');
        }
    }
}
</script>

<script src="{{ asset('assets/js/auth/login-silk.js') }}?v=1"></script>

@endsection
