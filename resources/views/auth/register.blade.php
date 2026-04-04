@extends('layouts.app')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top right, #f8f9fa, #dfe3e7);
        min-height: 100vh;
    }
    .register-container {
        max-width: 450px;
        margin: 60px auto;
    }
    .register-card {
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
    }
    .btn-primary {
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .brand-logo {
        font-size: 2rem;
        font-weight: 700;
        color: #0d6efd;
        text-align: center;
        margin-bottom: 1.5rem;
    }
</style>

<div class="container">
    <div class="register-container">
        <div class="brand-logo">
            <i class="bi bi-cloud-check-fill"></i>
            <div>{{ config('app.name', 'MyCloud') }}</div>
        </div>

        <div class="register-card">
            <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
            <p class="text-muted small mb-4">Bergabunglah untuk mulai mengelola file Anda.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small fw-bold text-secondary">{{ __('Nama Lengkap') }}</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Masukkan nama Anda">
                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold text-secondary">{{ __('Alamat Email') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-bold text-secondary">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password-confirm" class="form-label small fw-bold text-secondary">{{ __('Konfirmasi Password') }}</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary shadow-sm">
                        {{ __('Daftar Sekarang') }}
                    </button>
                </div>

                <div class="text-center">
                    <span class="small text-muted">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="small fw-bold text-decoration-none">Masuk di sini</a>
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