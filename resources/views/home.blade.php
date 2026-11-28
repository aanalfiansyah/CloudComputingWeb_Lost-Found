@extends('layouts.app')

@section('title', 'Beranda - Lost & Found')

@section('content')
{{-- Custom CSS --}}
<style>
    :root {
        --primary-color: #800000;
        --success-color: #28a745;
        --bg-light: #f8f9fa;
    }

    body {
        background-color: var(--bg-light);
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, #2c3e50 100%);
        color: white;
        padding: 90px 0 70px; /* Sedikit diperbesar paddingnya */
        border-radius: 0 0 50px 50px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .hero-pattern {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0.1;
        background-image: radial-gradient(#ffffff 1px, transparent 1px);
        background-size: 20px 20px;
    }

    .btn-hero {
        padding: 15px 40px; /* Tombol lebih besar */
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .btn-hero:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    }

    /* Section Headers */
    .section-title {
        position: relative;
        display: inline-block;
        padding-bottom: 10px;
        margin-bottom: 30px;
        font-weight: 800;
        color: #333;
    }
    .section-title::after {
        content: '';
        position: absolute;
        width: 50%;
        height: 4px;
        bottom: 0;
        left: 0;
        border-radius: 2px;
    }
    .title-lost::after { background-color: var(--primary-color); }
    .title-found::after { background-color: var(--success-color); }

    /* Cards */
    .item-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        background: white;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
    }
    .item-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    .card-img-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
    }
    .card-img-top {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .item-card:hover .card-img-top {
        transform: scale(1.1);
    }
    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* Empty State */
    .empty-state {
        background: white;
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        border: 2px dashed #ddd;
    }
</style>

{{-- Hero Section --}}
<div class="hero-section text-center shadow">
    <div class="hero-pattern"></div>
    <div class="container position-relative z-1">
        <h1 class="display-3 fw-bold mb-3">
            <img src="{{ asset('storage/telu.png') }}" style="height:90px; width:auto;" class="me-3">TelU Lost & Found
        </h1>
        <p class="lead mb-5 opacity-75 mx-auto" style="max-width: 600px;">
            Temukan barang yang hilang atau laporkan barang yang Anda temukan. <br>
            Mari saling membantu dalam komunitas ini.
        </p>
        
        {{-- BUTTON MENJADI SATU --}}
        <div class="d-flex justify-content-center">
            <a href="{{ route('items.create') }}" class="btn btn-light btn-hero text-danger">
                <i class="fas fa-plus-circle me-2"></i> Buat Laporan Baru
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- Statistik Singkat --}}
    <div class="row justify-content-center mb-5 mt-n5">
        <div class="col-md-8">
            <div class="card border-0 shadow rounded-pill overflow-hidden">
                <div class="card-body py-2 px-4 d-flex justify-content-around align-items-center">
                    <div class="text-center">
                        <h5 class="fw-bold mb-0 text-danger">{{ $lostItems->count() }}</h5>
                        <small class="text-muted">Hilang</small>
                    </div>
                    <div class="vr"></div>
                    <div class="text-center">
                        <h5 class="fw-bold mb-0 text-success">{{ $foundItems->count() }}</h5>
                        <small class="text-muted">Ditemukan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section: Barang Hilang --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title title-lost">Barang Hilang Terbaru</h2>
                <p class="text-muted mb-0">Bantu mereka menemukan barangnya kembali</p>
            </div>
            {{-- Tombol Lihat Semua (Opsional, arahkan ke halaman list barang hilang) --}}
            {{-- <a href="#" class="btn btn-link text-danger text-decoration-none fw-bold">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a> --}}
        </div>

        @if($lostItems->count())
        <div class="row g-4">
            @foreach($lostItems as $item)
            <div class="col-md-6 col-lg-4">
                <div class="item-card">
                    <div class="card-img-wrapper">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        <span class="badge bg-danger category-badge">
                            {{ $item->category->name ?? 'Umum' }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold text-truncate" style="max-width: 70%;">{{ $item->title }}</h5>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $item->date->format('d M') }}</small>
                        </div>
                        <p class="card-text text-muted small mb-3">
                            {{ Str::limit($item->description ?? 'Tidak ada deskripsi', 60) }}
                        </p>
                        <a href="{{ route('items.show', $item) }}" class="btn btn-outline-danger w-100 rounded-pill btn-sm">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <div class="mb-3 text-danger opacity-50">
                <i class="fas fa-check-circle fa-4x"></i>
            </div>
            <h5>Kabar Baik!</h5>
            <p class="text-muted">Belum ada laporan barang hilang saat ini.</p>
        </div>
        @endif
    </section>

    <hr class="my-5 opacity-25">

    {{-- Section: Barang Ditemukan --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title title-found">Barang Ditemukan</h2>
                <p class="text-muted mb-0">Barang-barang ini menunggu pemiliknya</p>
            </div>
            {{-- <a href="#" class="btn btn-link text-success text-decoration-none fw-bold">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a> --}}
        </div>

        @if($foundItems->count())
        <div class="row g-4">
            @foreach($foundItems as $item)
            <div class="col-md-6 col-lg-4">
                <div class="item-card">
                    <div class="card-img-wrapper">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                <i class="fas fa-box-open fa-3x"></i>
                            </div>
                        @endif
                        <span class="badge bg-success category-badge">
                            {{ $item->category->name ?? 'Umum' }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold text-truncate" style="max-width: 70%;">{{ $item->title }}</h5>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $item->date->format('d M') }}</small>
                        </div>
                        <p class="card-text text-muted small mb-3">
                            {{ Str::limit($item->description ?? 'Tidak ada deskripsi', 60) }}
                        </p>
                        <a href="{{ route('items.show', $item) }}" class="btn btn-outline-success w-100 rounded-pill btn-sm">
                            Klaim Barang
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <div class="mb-3 text-success opacity-50">
                <i class="fas fa-search fa-4x"></i>
            </div>
            <h5>Belum Ada Temuan</h5>
            <p class="text-muted">Tidak ada barang temuan yang dilaporkan baru-baru ini.</p>
        </div>
        @endif
    </section>

</div>
@endsection