@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header')
<div class="d-flex align-items-center justify-content-center py-1" style="gap: 12px;">
    <img src="{{ asset('images/maintek.png') }}"
         alt="Logo Majuin"
         width="56"
         height="56"
         fetchpriority="high"
         class="img-fluid">

    <h1 class="h3 font-weight-bold mb-0" style="color: #171717;">
        PayNet
    </h1>
</div>
@stop

@section('auth_body')
@if(session('error'))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@endif

<form action="{{ route('login') }}" method="POST" id="loginForm" novalidate>
    @csrf

    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="nama@paynet.com"
            autocomplete="email"
            required
            autofocus>
        @error('email')
            <div class="invalid-feedback" role="alert">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <div class="input-group">
            <input
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required>
            <div class="input-group-append">
                <button
                    type="button"
                    id="togglePassword"
                    class="btn btn-secondary"
                    aria-label="Tampilkan password"
                    aria-pressed="false"
                    style="min-width: 44px; min-height: 44px;">
                    <i id="eye" class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="custom-control custom-checkbox">
            <input
                type="checkbox"
                class="custom-control-input"
                id="remember"
                name="remember"
                {{ old('remember') ? 'checked' : '' }}>
            <label class="custom-control-label font-weight-normal" for="remember">
                Ingat saya
            </label>
        </div>
    </div>

    <button
        type="submit"
        id="loginSubmitBtn"
        class="btn btn-primary btn-block"
        style="min-height: 44px;">
        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
        <span>Masuk</span>
    </button>

    <div class="d-flex align-items-center my-3">
        <hr class="flex-grow-1 m-0" style="border-color: #EAEAEA;">
        <span class="px-2 text-muted" style="font-size: 0.8125rem;">atau</span>
        <hr class="flex-grow-1 m-0" style="border-color: #EAEAEA;">
    </div>

    <a href="{{ route('auth.google') }}"
       class="btn btn-secondary btn-block"
       style="min-height: 44px;">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
        </svg>
        <span>Masuk dengan Google</span>
    </a>
</form>
@stop

@section('auth_footer')
<div class="text-center">
    <small class="text-muted">
        &copy; {{ date('Y') }} PayNet &middot; PT Maintek Juara Intisolusi
    </small>
</div>
@stop

@section('css')
<style>
    body.login-page {
        background-color: #F3F3F3;
        min-height: 100dvh;
    }

    .login-logo {
        display: none;
    }

    .login-box {
        width: 100%;
        max-width: 420px;
        padding: 0 16px;
        margin: 0 auto;
    }

    .login-page .card {
        border: 1px solid #EAEAEA;
        border-radius: 18px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.025);
    }

    .login-page .card-body {
        padding: 1.75rem;
    }

    .login-page .form-control {
        min-height: 44px;
    }
</style>
@stop

@section('js')
<script>
    (function () {
        var toggleBtn = document.getElementById('togglePassword');
        var passwordInput = document.getElementById('password');
        var eyeIcon = document.getElementById('eye');
        var loginForm = document.getElementById('loginForm');
        var submitBtn = document.getElementById('loginSubmitBtn');

        if (toggleBtn && passwordInput && eyeIcon) {
            toggleBtn.addEventListener('click', function () {
                var isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                eyeIcon.classList.toggle('fa-eye', !isHidden);
                eyeIcon.classList.toggle('fa-eye-slash', isHidden);
            });
        }

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Memproses...</span>';
            });
        }
    })();
</script>
@stop
