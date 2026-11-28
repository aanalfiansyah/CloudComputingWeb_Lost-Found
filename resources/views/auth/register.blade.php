@extends('layouts.app')

@section('title', 'Daftar - Lost & Found')

@section('content')

<style>
    :root {
        --primary-color: #800000;
        --primary-hover: #990000;
    }

    .register-wrapper {
        min-height: 85vh; 
        display: flex;
        align-items: center;
        justify-content: center;
        
        /* Membuat posisi kartu visual agak ke atas */
        padding-top: 40px;
        padding-bottom: 15vh;
        
        background-color: #f8f9fa;
        position: relative;
    }

    /* Pattern Background Halus */
    .register-wrapper::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0.05;
        background-image: radial-gradient(#800000 1px, transparent 1px);
        background-size: 30px 30px;
        z-index: 0;
        pointer-events: none;
    }

    .register-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 480px; /* Sedikit lebih lebar dari login karena field lebih banyak */
        width: 100%;
        position: relative;
        z-index: 1;
        border: 1px solid rgba(0,0,0,0.02);
        
        /* Animasi masuk */
        animation: slideUp 0.5s ease-out forwards;
    }

    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .register-header {
        background: white;
        padding: 35px 30px 10px;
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
        font-size: 28px;
    }

    .register-body {
        padding: 10px 30px 40px;
    }

    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        color: #555;
        margin-bottom: 0.5rem;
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

    .btn-register {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        margin-top: 10px;
    }

    .btn-register:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.3);
        color: white;
    }

    .login-text {
        font-size: 0.95rem;
        color: #666;
    }
    .login-link {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
    }
    .login-link:hover {
        text-decoration: underline;
    }
</style>

<div class="register-wrapper">
    <div class="register-card">

        {{-- Header Minimalis --}}
        <div class="register-header">
            <div class="icon-circle">
                <i class="fas fa-user-plus"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Buat Akun Baru</h4>
            <p class="text-muted small">Bergabunglah dengan komunitas kami</p>
        </div>

        <div class="register-body">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Anda" required value="{{ old('name') }}" autofocus>
                    @error('name')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required value="{{ old('email') }}">
                    @error('email')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                {{-- Tombol Daftar --}}
                <button type="submit" class="btn btn-register w-100">
                    Daftar Sekarang
                </button>

                <hr class="my-4 opacity-10">

                <div class="text-center login-text">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="login-link">Masuk</a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection