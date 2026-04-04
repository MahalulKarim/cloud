@extends('layouts.app')

@section('content')
<style>
    .login-container {
        max-width: 400px;
        margin: 40px auto;
    }
    .login-card {
        border: none;
        border-radius: 24px;
        background: white;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        padding: 40px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e9ecef;
        background-color: #f8f9fa;
    }
    .form-control:focus {
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        border-color: #0d6efd;
    }
    .btn-primary {
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .brand-logo {
        text-align: center;
        margin-bottom: 2rem;
    }
    .brand-logo i {
        font-size: 3rem;
        color: #0d6efd;
    }
</style>

<div class="container">
    <div class="login-container">
        <div class="brand-logo">
            <i class="bi bi-cloud-check-fill"></i>
            <h2 class="fw-bold mt-2 text-dark">{{ config('app.name', 'MyCloud') }}</h2>
        </div>

        <div class="login-card">
            <h4 class="fw-bold mb-1">Selamat Datang</h4>
            <p class="text-muted small mb-4">Silakan masuk untuk mengelola file Anda.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold text-secondary">{{ __('Alamat Email') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label small fw-bold text-secondary">{{ __('Password') }}</label>
                        @if (Route::has('password.request'))
                            <a class="small text-decoration-none" href="{{ route('password.request') }}">Lupa?</a>
                        @endif
                    </div>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" border for="remember">
                            {{ __('Ingat saya di perangkat ini') }}
                        </label>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary shadow-sm">
                        {{ __('Masuk Sekarang') }}
                    </button>
                </div>

                <div class="text-center">
                    <span class="small text-muted">Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="small fw-bold text-decoration-none">Daftar Gratis</a>
                </div>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="/" class="text-secondary small text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection