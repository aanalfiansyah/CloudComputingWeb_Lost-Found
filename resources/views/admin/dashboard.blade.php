@extends('layouts.app')

@section('title', 'Admin Dashboard - Lost & Found')

@section('content')
{{-- Custom CSS untuk Halaman Ini --}}
<style>
    /* Hero Section Gradient */
    .admin-hero {
        background: linear-gradient(135deg, #800000 0%, #2c3e50 100%);
        color: white;
        padding-top: 50px;
        padding-bottom: 100px; /* Padding bawah besar untuk area overlap */
        position: relative;
        overflow: hidden;
        margin-top: -1.5rem; /* Kompensasi padding container dari layout utama jika ada */
        border-radius: 0 0 40px 40px;
    }

    /* Pattern Background */
    .hero-pattern {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0.1;
        background-image: radial-gradient(#ffffff 1px, transparent 1px);
        background-size: 20px 20px;
        pointer-events: none;
    }

    /* Container untuk konten yang naik ke atas (Overlap) */
    .content-overlap {
        margin-top: -60px; /* Menarik konten ke atas menutupi bagian bawah hero */
        position: relative;
        z-index: 10; /* Memastikan konten berada di DEPAN background hero */
    }

    /* Card Styling */
    .dashboard-card {
        background: #fff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        overflow: hidden;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    /* Icon Bulat pada Statistik */
    .stat-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    /* Warna Background Soft untuk Icon */
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.15); color: #dc3545; }
    .bg-soft-success { background-color: rgba(40, 167, 69, 0.15); color: #28a745; }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.15); color: #ffc107; }
    .bg-soft-info { background-color: rgba(23, 162, 184, 0.15); color: #17a2b8; }

    /* Table Customization */
    .table-custom thead th {
        background-color: #f8f9fa;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef;
        padding: 1rem;
    }
    .table-custom tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f1f1;
        font-size: 0.9rem;
    }
    .table-custom tr:last-child td {
        border-bottom: none;
    }
</style>

{{-- 1. HERO SECTION (Full Width) --}}
<div class="admin-hero">
    <div class="hero-pattern"></div>
    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold mb-2"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h2>
                <p class="mb-0 opacity-75 lead" style="font-size: 1rem;">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Berikut ringkasan aktivitas terbaru.
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="d-inline-block bg-white bg-opacity-10 backdrop-blur rounded-pill px-4 py-2 border border-white border-opacity-25">
                    <i class="far fa-calendar-alt me-2"></i> {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. MAIN CONTENT (Overlapping Hero) --}}
<div class="container content-overlap pb-5">
    
    {{-- Baris Kartu Statistik --}}
    <div class="row g-4 mb-5">
        {{-- Card 1: Barang Hilang --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="dashboard-card p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-soft-danger me-3">
                        <i class="fas fa-search"></i>
                    </div>
                    <div>
                        <p class="text-muted text-uppercase fw-bold small mb-1">Hilang</p>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_lost'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Barang Ditemukan --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="dashboard-card p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-soft-success me-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-muted text-uppercase fw-bold small mb-1">Ditemukan</p>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_found'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Pending Items --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="dashboard-card p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-soft-warning me-3">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div>
                        <p class="text-muted text-uppercase fw-bold small mb-1">Verifikasi</p>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['pending_items'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 4: Pending Claims --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="dashboard-card p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-soft-info me-3">
                        <i class="fas fa-hand-paper"></i>
                    </div>
                    <div>
                        <p class="text-muted text-uppercase fw-bold small mb-1">Klaim Baru</p>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['pending_claims'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Tabel Data --}}
    <div class="row g-4">
        {{-- Kolom Kiri: Barang Terbaru --}}
        <div class="col-lg-6">
            <div class="dashboard-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">Laporan Terbaru</h5>
                        <a href="{{ route('admin.items.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">Lihat Semua</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Pelapor</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded p-2 me-2 text-center" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-box text-secondary"></i>
                                                </div>
                                                <div style="line-height: 1.2;">
                                                    <span class="d-block fw-bold text-dark text-truncate" style="max-width: 150px;">{{ $item->title }}</span>
                                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $item->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ Str::limit($item->user->name, 15) }}</td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-{{ $item->status === 'verified' ? 'success' : 'warning' }} px-3 py-2">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                                            <p class="mb-0">Belum ada data laporan terbaru.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Klaim Terbaru --}}
        <div class="col-lg-6">
            <div class="dashboard-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">Permintaan Klaim</h5>
                        <a href="{{ route('admin.claims.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat Semua</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Pengklaim</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentClaims as $claim)
                                    <tr>
                                        <td>
                                            <span class="d-block fw-bold text-dark text-truncate" style="max-width: 150px;">
                                                {{ $claim->item->title ?? 'Item dihapus' }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($claim->user->name, 15) }}</td>
                                        <td class="text-center">
                                            @php
                                                $statusClass = match($claim->status) {
                                                    'approved' => 'success',
                                                    'rejected' => 'danger',
                                                    default => 'warning'
                                                };
                                                $statusLabel = match($claim->status) {
                                                    'approved' => 'Disetujui',
                                                    'rejected' => 'Ditolak',
                                                    default => 'Menunggu'
                                                };
                                            @endphp
                                            <span class="badge rounded-pill bg-{{ $statusClass }} px-3 py-2">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            <i class="fas fa-clipboard-check fa-2x mb-2 opacity-25"></i>
                                            <p class="mb-0">Belum ada klaim terbaru.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection