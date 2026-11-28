@extends('layouts.app')

@section('title', 'Masuk - Lost & Found')

@section('content')

<style>
    :root {
        --primary-color: #800000;
        --primary-hover: #990000;
    }

    /* Mengatur posisi tengah secara vertikal dan horizontal */
    .login-wrapper {
        min-height: 80vh; /* Agar footer tidak naik jika layar tinggi */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        background-color: #f8f9fa;
        position: relative;
    }

    /* Pattern Background Halus (Opsional, agar tidak terlalu polos) */
    .login-wrapper::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0.05;
        background-image: radial-gradient(#800000 1px, transparent 1px);
        background-size: 30px 30px;
        z-index: 0;
        pointer-events: none;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 420px;
        width: 100%;
        position: relative;
        z-index: 1;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .login-header {
        background: white;
        padding: 40px 30px 10px;
        text-align: center;
    }

    .icon-circle {
        width: 70px;
        height: 70px;
        background-color: rgba(128, 0, 0, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 30px;
    }

    .login-body {
        padding: 10px 30px 40px;
    }

    /* Input Styling */
    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        color: #555;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        background-color: #fcfcfc;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(128, 0, 0, 0.1);
        background-color: #fff;
    }

    /* Button Styling */
    .btn-login {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 50px; /* Pill shape */
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        margin-top: 10px;
    }

    .btn-login:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.3);
        color: white;
    }

    /* Links */
    .forgot-link {
        color: #6c757d;
        font-size: 0.9rem;
        transition: color 0.2s;
    }
    .forgot-link:hover {
        color: var(--primary-color);
    }

    .register-text {
        font-size: 0.95rem;
        color: #666;
    }
    .register-link {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
    }
    .register-link:hover {
        text-decoration: underline;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        
        {{-- Header dengan Ikon Bulat --}}
        <div class="login-header">
            <div class="icon-circle">
                <i class="fas fa-user-lock"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
            <p class="text-muted small">Silakan masuk untuk melanjutkan</p>
        </div>

        <div class="login-body">
            {{-- Alert Messages --}}
            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show text-sm py-2">
                    <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show text-sm py-2">
                    <i class="fas fa-exclamation-circle me-1"></i> Email atau password salah.
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                {{-- Email Input --}}
                <div class="mb-3">
                    <label class="form-label">Alamat Email</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="nama@contoh.com" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                {{-- Password Input --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label mb-0">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link text-decoration-none small">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <input type="password" name="password" class="form-control mt-2" placeholder="••••••••" required>
                </div>

                {{-- Remember Me --}}
                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn btn-login w-100">
                    Masuk Sekarang
                </button>

                <hr class="my-4 opacity-10">

                <div class="text-center register-text">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="register-link">Daftar</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection