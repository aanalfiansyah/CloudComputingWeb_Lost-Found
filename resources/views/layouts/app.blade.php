<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lost & Found')</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #800000;
            --primary-hover: #600000;
            --text-dark: #2c3e50;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 5px;
            transition: color 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }

        .btn-auth {
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }

        /* Login button */
        .btn-login {
            color: #fff !important;
            background-color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }
        .btn-login:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #fff !important;
        }

        /* Register button */
        .btn-register {
            color: #fff !important;
            background-color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }
        .btn-register:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #fff !important;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 0; /* Hapus margin bawah agar tidak ada spasi di fixed container */
        }
        
        /* === FLASH MESSAGE POPUP STYLING (NEW) === */
        .flash-message-container {
            position: fixed;
            top: 20px; /* Jarak dari atas */
            left: 50%;
            transform: translateX(-50%); /* Pusatkan secara horizontal */
            width: 90%; /* Lebar notifikasi */
            max-width: 500px; /* Batas lebar maksimum */
            z-index: 2000; /* Pastikan di atas semua elemen, termasuk navbar (z-index 1030) dan modal (z-index 1050) */
            pointer-events: none; /* Izinkan klik menembus container */
        }

        .flash-message-container .alert {
            pointer-events: auto; /* Aktifkan klik di dalam alert */
        }
        /* ========================================= */

        /* Footer Styling */
        footer {
            margin-top: auto;
            background-color: #2b2b2b;
            color: #ccc;
            padding: 40px 0 20px;
        }
        footer a {
            color: #fff;
            text-decoration: none;
            transition: color 0.2s;
        }
        footer a:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    
    {{-- Flash Messages Wrapper (POPUP) --}}
    {{-- Diposisikan FIXED agar tidak menggeser konten --}}
    <div class="flash-message-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle me-2 fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('storage/telu.png') }}" style="height:40px; width:auto;" class="me-2">
                <span>TelU Lost & Found</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ms-lg-4">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.items.index') }}">Barang</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.locations.index') }}">Lokasi</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.claims.index') }}">Klaim</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('items.create') }}">Buat Laporan</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('items.my-reports') }}">Laporan Saya</a></li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav align-items-center gap-2">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link btn btn-auth btn-login px-4 py-2" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-auth btn-register px-4 py-2" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" data-bs-toggle="dropdown">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=800000&color=fff" class="rounded-circle me-1" width="30" height="30" alt="User">
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2">
                                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="">
        {{-- Konten tidak lagi diapit oleh wrapper flash messages di sini --}}
        @yield('content')
    </main>

    {{-- Footer Modern --}}
    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-12">
                    <a class="fw-bold text-white mb-2" class="fas me-2" href="{{ route('home') }}">
                        <img src="{{ asset('storage/telu.png') }}" style="height:30px; width:auto;" class="me-1">
                        <span>TelU Lost & Found</span><br><br>
                    </a>
                    <p class="small">
                        Platform komunitas untuk membantu Anda menemukan barang yang hilang atau melaporkan barang temuan. Mari saling membantu.
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="text-white fw-bold mb-3">Tautan</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="mb-2"><a href="#">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-6">
                    <h6 class="text-white fw-bold mb-3">Hubungi Kami</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> support@lostfound.id</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +62 812 3456 7890</li>
                    </ul>
                    <div class="mt-3">
                        <a href="#" class="me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary mt-4 pt-4 text-center small">
                <p class="mb-0">&copy; {{ date('Y') }} Lost & Found App. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>