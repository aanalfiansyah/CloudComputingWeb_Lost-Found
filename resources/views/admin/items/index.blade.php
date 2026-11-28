@extends('layouts.app')

@section('title', 'Manajemen Barang - Admin')

@section('content')
<style>
    /* Header Gradient & Layout */
    .admin-header {
        background: linear-gradient(135deg, #800000 0%, #2c3e50 100%);
        color: white;
        padding-top: 50px;
        padding-bottom: 100px; /* DIUBAH: Dikembalikan ke 100px untuk membuat header besar */
        position: relative;
        overflow: hidden;
        margin-top: -1.5rem; 
        border-radius: 0 0 40px 40px;
    }
    
    .header-pattern {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(#ffffff 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.1;
    }

    /* Card & Filter Styling */
    .content-container { 
        position: relative; 
        z-index: 10; /* DIUBAH: Ditambahkan kembali agar card menindih bagian bawah header */
        margin-top: -60px; /* DIUBAH: Nilai negatif yang lebih besar untuk menaikkan card (efek overlap) */
    }

    .custom-card {
        border: none;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .form-select-custom {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        padding: 10px 15px;
    }
    .form-select-custom:focus {
        border-color: #800000;
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1);
    }

    /* Table Styling */
    .table-custom thead th {
        background-color: #f8f9fa;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        color: #6c757d;
        border-bottom: 2px solid #eee;
        padding: 15px;
        letter-spacing: 0.5px;
    }
    .table-custom tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f8f9fa;
        font-size: 0.9rem;
    }
    
    /* Item Thumbnail */
    .item-thumb {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 8px;
    }
    .item-icon-placeholder {
        width: 45px;
        height: 45px;
        background-color: #f1f3f5;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
    }
</style>

{{-- 1. Header Section --}}
<div class="admin-header">
    <div class="header-pattern"></div>
    <div class="container position-relative z-1">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-boxes me-2"></i> Manajemen Barang</h2>
                <p class="mb-0 opacity-75">Kelola semua laporan barang hilang dan ditemukan</p>
            </div>
        </div>
    </div>
</div>

{{-- 2. Content Section (Overlap untuk menyamakan ukuran header) --}}
<div class="container content-container pb-5">

    {{-- Filter Card --}}
    <div class="custom-card mb-4 p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Filter Status</label>
                <select name="status" class="form-select form-select-custom">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Perlu Verifikasi)</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified (Tayang)</option>
                    <option value="claimed" {{ request('status') == 'claimed' ? 'selected' : '' }}>Claimed (Selesai)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Filter Tipe</label>
                <select name="type" class="form-select form-select-custom">
                    <option value="">Semua Tipe</option>
                    <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>Hilang</option>
                    <option value="found" {{ request('type') == 'found' ? 'selected' : '' }}>Ditemukan</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger flex-grow-1 rounded-pill fw-bold" style="background-color: #800000; border-color: #800000;">
                        <i class="fas fa-filter me-2"></i> Terapkan
                    </button>
                    @if(request()->has('status') || request()->has('type'))
                        <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary rounded-pill px-3" data-bs-toggle="tooltip" title="Reset Filter">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card --}}
    <div class="custom-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Info Barang</th>
                            <th>Kategori</th>
                            <th>Pelapor</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" class="item-thumb shadow-sm" alt="img">
                                            @else
                                                <div class="item-icon-placeholder shadow-sm">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark text-truncate" style="max-width: 200px;">{{ $item->title }}</div>
                                            <div class="small text-muted">ID: #{{ $item->id }} &bull; {{ $item->date->format('d M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border">
                                        {{ $item->category->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small fw-bold">{{ $item->user->name }}</div>
                                    <div class="small text-muted" style="font-size: 0.75rem;">{{ $item->user->email }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-soft-{{ $item->type === 'lost' ? 'danger' : 'success' }} text-{{ $item->type === 'lost' ? 'danger' : 'success' }} px-3">
                                        {{ $item->type === 'lost' ? 'Hilang' : 'Ditemukan' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusColor = match($item->status) {
                                            'verified' => 'success',
                                            'pending' => 'warning',
                                            'claimed' => 'secondary',
                                            default => 'dark'
                                        };
                                        $statusIcon = match($item->status) {
                                            'verified' => 'check-circle',
                                            'pending' => 'clock',
                                            'claimed' => 'handshake',
                                            default => 'question'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }} rounded-pill px-3 py-2">
                                        <i class="fas fa-{{ $statusIcon }} me-1"></i> {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        {{-- 1. Tombol Verifikasi (Hanya jika pending) --}}
                                        @if($item->status === 'pending')
                                            <form action="{{ route('admin.items.verify', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success rounded-start" title="Verifikasi">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- 2. Tombol Hapus (Logic Radius: Jika ada tombol verifikasi, rounded-end. Jika sendiri, rounded full) --}}
                                        <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger {{ $item->status === 'pending' ? 'rounded-end' : 'rounded' }}" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini secara permanen?')" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="opacity-50 mb-3">
                                        <i class="fas fa-folder-open fa-3x text-secondary"></i>
                                    </div>
                                    <h6 class="text-muted">Tidak ada data barang yang ditemukan</h6>
                                    @if(request()->has('status') || request()->has('type'))
                                        <p class="small text-muted">Coba ubah filter pencarian Anda.</p>
                                        <a href="{{ route('admin.items.index') }}" class="btn btn-sm btn-outline-primary">Reset Filter</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($items->hasPages())
                <div class="p-3 border-top">
                    {{ $items->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
    .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); }
    .page-link { color: #800000; }
    .page-item.active .page-link { background-color: #800000; border-color: #800000; color: white; }
</style>
@endsection