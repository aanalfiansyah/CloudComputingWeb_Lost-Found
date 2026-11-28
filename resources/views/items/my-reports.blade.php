@extends('layouts.app')

@section('title', 'Laporan Saya')

@section('content')

<style>
    :root {
        --primary-color: #800000;
        --secondary-bg: #f8f9fa;
        --card-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    body {
        background-color: var(--secondary-bg);
    }

    .page-header {
        background: white;
        padding: 30px 20px;
        border-radius: 15px;
        box-shadow: var(--card-shadow);
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .nav-pills-custom {
        background: #e9ecef;
        padding: 6px;
        border-radius: 50px;
        display: inline-flex;
    }

    .nav-pills-custom .nav-link {
        border-radius: 50px;
        color: #6c757d;
        font-weight: 600;
        padding: 10px 30px;
        transition: all 0.3s ease;
        border: none;
    }

    .nav-pills-custom .nav-link:hover {
        color: var(--primary-color);
        background: rgba(128, 0, 0, 0.05);
    }

    .nav-pills-custom .nav-link.active {
        background-color: var(--primary-color);
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(128, 0, 0, 0.3);
    }

    .item-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: var(--card-shadow);
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 5px solid transparent;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }

    .item-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .item-card.type-lost { border-left-color: #dc3545; }
    .item-card.type-found { border-left-color: #198754; }

    .item-thumb {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
        margin-right: 20px;
        background-color: #f1f1f1;
    }

    .item-content {
        flex: 1;
        min-width: 200px;
    }

    .item-meta {
        font-size: 0.85rem;
        color: #888;
        display: flex;
        gap: 15px;
        align-items: center;
        margin-top: 5px;
    }

    .item-actions {
        display: flex;
        gap: 10px;
    }

    .badge-soft {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    .bg-soft-danger { background-color: #ffe5e5; color: #dc3545; }
    .bg-soft-success { background-color: #e5ffe9; color: #198754; }
    .bg-soft-warning { background-color: #fff8e1; color: #f39c12; }

    /* Action Buttons */
    .btn-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: none;
        text-decoration: none;
    }
    .btn-icon:hover { opacity: 0.8; }
    .btn-info-custom { background: #e3f2fd; color: #0d6efd; }
    .btn-edit-custom { background: #fff3cd; color: #856404; }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        background: white;
        border-radius: 15px;
        border: 2px dashed #e9ecef;
    }
    .empty-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .item-card { flex-direction: column; align-items: flex-start; }
        .item-thumb { width: 100%; height: 150px; margin-bottom: 15px; margin-right: 0; }
        .item-actions { width: 100%; justify-content: flex-end; margin-top: 15px; }
    }
</style>

<div class="container py-4">

    {{-- HEADER & TABS --}}
    <div class="page-header animate__animated animate__fadeInDown">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--primary-color);">Laporan Saya</h3>
            <p class="text-muted mb-0">Kelola laporan kehilangan dan klaim barang Anda</p>
        </div>
        
        {{-- BUTTONS (TABS) --}}
        <ul class="nav nav-pills nav-pills-custom" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="pill" href="#items">
                    <i class="fas fa-box-open me-2"></i>Laporan Saya
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="pill" href="#claims">
                    <i class="fas fa-hand-holding me-2"></i>Klaim
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        
        {{-- TAB 1: LAPORAN BARANG --}}
        <div class="tab-pane fade show active" id="items">
            
            <div class="row">
                <div class="col-md-12">
                    @forelse($myItems as $item)
                        <div class="item-card type-{{ $item->type }}">
                            {{-- Image --}}
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Foto" class="item-thumb">
                            @else
                                <div class="item-thumb d-flex align-items-center justify-content-center bg-light text-muted">
                                    <i class="fas fa-image fa-2x"></i>
                                </div>
                            @endif

                            {{-- Content --}}
                            <div class="item-content">
                                <div class="d-flex align-items-center mb-1">
                                    <h5 class="fw-bold mb-0 text-dark">{{ $item->title }}</h5>
                                    @if($item->type == 'lost')
                                        <span class="badge bg-soft-danger ms-2"><i class="fas fa-search me-1"></i>Hilang</span>
                                    @else
                                        <span class="badge bg-soft-success ms-2"><i class="fas fa-check me-1"></i>Ditemukan</span>
                                    @endif
                                </div>
                                
                                <p class="text-muted small mb-2 text-truncate" style="max-width: 400px;">
                                    {{ Str::limit($item->description, 80) }}
                                </p>

                                <div class="item-meta">
                                    <span><i class="far fa-calendar me-1"></i> {{ $item->date->format('d M Y') }}</span>
                                    <span><i class="fas fa-tag me-1"></i> {{ $item->category->name }}</span>
                                    
                                    {{-- Status Laporan --}}
                                    @if($item->status == 'verified')
                                        <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i>Terverifikasi</span>
                                    @else
                                        <span class="text-warning fw-bold"><i class="fas fa-clock me-1"></i>Menunggu</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="item-actions">
                                <a href="{{ route('items.show', $item) }}" class="btn-icon btn-info-custom" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('items.edit', $item) }}" class="btn-icon btn-edit-custom" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-folder-open empty-icon"></i>
                            <h5>Belum ada laporan</h5>
                            <p class="text-muted">Anda belum pernah melaporkan barang hilang atau ditemukan.</p>
                            <a href="{{ route('items.create') }}" class="btn btn-primary rounded-pill px-4 mt-2" style="background-color: var(--primary-color); border:none;">
                                <i class="fas fa-plus me-2"></i> Buat Laporan
                            </a>
                        </div>
                    @endforelse

                    <div class="mt-4">
                        {{ $myItems->links() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: KLAIM SAYA --}}
        <div class="tab-pane fade" id="claims">
            <div class="row">
                <div class="col-md-12">
                    @forelse($myClaims as $claim)
                        <div class="item-card" style="border-left-color: #6c757d;">
                            {{-- Icon for Claim --}}
                            <div class="item-thumb d-flex align-items-center justify-content-center bg-light text-secondary">
                                <i class="fas fa-hand-paper fa-2x"></i>
                            </div>

                            <div class="item-content">
                                <h5 class="fw-bold mb-1">Klaim: {{ $claim->item->title }}</h5>
                                <p class="text-muted small mb-2">
                                    "{{ Str::limit($claim->description, 60) }}"
                                </p>
                                <div class="item-meta">
                                    <span><i class="far fa-clock me-1"></i> Diajukan: {{ $claim->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="text-end px-3">
                                <small class="text-muted d-block mb-1">Status Klaim</small>
                                @if($claim->status === 'approved')
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i> Disetujui
                                    </span>
                                @elseif($claim->status === 'rejected')
                                    <span class="badge bg-danger rounded-pill px-3 py-2">
                                        <i class="fas fa-times-circle me-1"></i> Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                        <i class="fas fa-spinner fa-spin me-1"></i> Diproses
                                    </span>
                                @endif
                                
                                @if($claim->admin_notes)
                                    <div class="small text-danger mt-2 fst-italic">
                                        Note: {{ $claim->admin_notes }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-inbox empty-icon"></i>
                            <h5>Belum ada klaim</h5>
                            <p class="text-muted">Anda belum pernah mengajukan klaim atas barang temuan.</p>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4 mt-2">
                                <i class="fas fa-search me-2"></i> Cari Barang
                            </a>
                        </div>
                    @endforelse

                    <div class="mt-4">
                        {{ $myClaims->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection