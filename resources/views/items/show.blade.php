@extends('layouts.app')

@section('title', $item->title)

@section('content')

<style>
    :root {
        --primary-color: #800000;
        --text-muted: #6c757d;
        --card-radius: 16px;
    }

    body {
        background-color: #f8f9fa;
    }

    .hero-image-container {
        width: 100%;
        height: 400px;
        background-color: #e9ecef;
        border-radius: var(--card-radius);
        overflow: hidden;
        position: relative;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .hero-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .no-image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #adb5bd;
    }

    .detail-card, .sidebar-card {
        background: white;
        border: none;
        border-radius: var(--card-radius);
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        margin-bottom: 20px;
    }

    .badge-soft {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-soft-danger { background: #ffe5e5; color: #d63384; }
    .badge-soft-success { background: #e5ffe9; color: #198754; }
    .badge-soft-warning { background: #fff8e1; color: #f39c12; }

    .meta-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .meta-icon {
        width: 40px;
        height: 40px;
        background: #f8f9fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        margin-right: 15px;
        flex-shrink: 0;
    }

    .btn-action {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.3s;
    }

    .btn-claim {
        background-color: var(--primary-color);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(128,0,0,0.3);
    }
    .btn-claim:hover { background-color: #600000; transform: translateY(-2px); }

    .claims-list-item {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        margin-bottom: 10px;
        border-left: 4px solid #dee2e6;
    }

    .divider { height: 1px; background: #eee; margin: 25px 0; }

</style>

<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('items.my-reports') }}" class="text-decoration-none text-muted">Laporan Saya</a></li>
            <li class="breadcrumb-item active text-dark" aria-current="page">{{ Str::limit($item->title, 20) }}</li>
        </ol>
    </nav>

    <div class="row g-4">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-8">

            {{-- Hero Image --}}
            <div class="hero-image-container">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" class="hero-image" alt="{{ $item->title }}">
                @else
                    <div class="no-image-placeholder">
                        <i class="fas fa-camera fa-4x mb-3 opacity-25"></i>
                        <span class="fw-semibold">Tidak ada foto dilampirkan</span>
                    </div>
                @endif

                {{-- Type Badge --}}
                <div style="position: absolute; top: 20px; left: 20px;">
                    @if($item->type === 'lost')
                        <span class="badge-soft badge-soft-danger bg-white shadow-sm">
                            <i class="fas fa-search"></i> Kehilangan
                        </span>
                    @else
                        <span class="badge-soft badge-soft-success bg-white shadow-sm">
                            <i class="fas fa-hand-holding-heart"></i> Ditemukan
                        </span>
                    @endif
                </div>
            </div>

            {{-- Detail Barang --}}
            <div class="detail-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="fw-bold mb-0">{{ $item->title }}</h2>
                    <span class="badge-soft {{ $item->status === 'verified' ? 'badge-soft-success' : 'badge-soft-warning' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                <div class="d-flex gap-3 text-muted small mb-4">
                    <span><i class="fas fa-clock me-1"></i> {{ $item->created_at->diffForHumans() }}</span>
                    <span><i class="fas fa-eye me-1"></i> Dilihat 120x</span>
                </div>

                <h5 class="fw-bold text-dark mb-3">Deskripsi Lengkap</h5>
                <p class="text-secondary" style="line-height: 1.8;">
                    {{ $item->description }}
                </p>

                <div class="divider"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="meta-item">
                            <div class="meta-icon"><i class="fas fa-tags"></i></div>
                            <div>
                                <small class="text-muted d-block">Kategori</small>
                                <span class="fw-semibold">{{ $item->category->name }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="meta-item">
                            <div class="meta-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div>
                                <small class="text-muted d-block">Tanggal Kejadian</small>
                                <span class="fw-semibold">{{ $item->date->format('d F Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="meta-item">
                            <div class="meta-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <small class="text-muted d-block">Lokasi</small>
                                <span class="fw-semibold">{{ $item->location ? $item->location->name : 'Lokasi tidak spesifik' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-4">

            {{-- Info Pelapor --}}
            <div class="sidebar-card">
                <h6 class="text-uppercase text-muted fw-bold small mb-3">Informasi Pelapor</h6>
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted fw-bold"
                        style="width: 50px; height: 50px; font-size: 1.2rem;">
                        {{ substr($item->user->name, 0, 1) }}
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 fw-bold">{{ $item->user->name }}</h6>
                        <small class="text-muted">Bergabung {{ $item->user->created_at->format('M Y') }}</small>
                    </div>
                </div>
            </div>

            {{-- Tombol Klaim untuk barang ditemukan --}}
            @auth
                @if($item->type === 'found' && $item->user_id !== auth()->id() && $item->status === 'verified')
                    <div class="sidebar-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-hand-paper me-1"></i> Klaim Barang</h6>
                        <p class="small text-muted mb-2">Apakah barang ini milik Anda? Ajukan klaim sekarang.</p>
                        <a href="{{ route('claims.create', ['item_id' => $item->id]) }}" class="btn btn-action btn-claim w-100">
                            <i class="fas fa-paper-plane"></i> Ajukan Klaim
                        </a>
                    </div>
                @endif
            @endauth

            {{-- Form & Daftar Komentar --}}
            <div class="sidebar-card">
                <h6 class="fw-bold mb-3"><i class="fas fa-comments me-1"></i> Komentar</h6>

                {{-- Form komentar --}}
                @auth
                    <form action="{{ route('comments.store') }}" method="POST" class="mb-3">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <textarea name="comment" class="form-control mb-2" rows="2" placeholder="Tulis komentar..." required>{{ old('comment') }}</textarea>
                        <button type="submit" class="btn btn-primary w-100">Kirim</button>
                    </form>
                @else
                    <p class="small text-muted mb-3">Silakan login untuk menulis komentar.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 rounded-pill">Login Sekarang</a>
                @endauth

                {{-- List komentar --}}
                @if($item->comments->count() > 0)
                    <div class="comments-list" style="max-height: 300px; overflow-y:auto;">
                        @foreach($item->comments as $comment)
                            <div class="claims-list-item">
                                <div class="d-flex justify-content-between">
                                    <strong class="small">{{ $comment->user->name }}</strong>
                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 mt-1 text-secondary" style="font-size: 0.85rem;">{{ $comment->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>

@endsection
