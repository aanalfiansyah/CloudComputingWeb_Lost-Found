@extends('layouts.app')

@section('title', 'Manajemen Lokasi - Admin')

@section('content')
<style>
    /* Header Gradient & Layout (Konsisten dengan halaman Admin lainnya) */
    .admin-header {
        background: linear-gradient(135deg, #800000 0%, #2c3e50 100%);
        color: white;
        padding-top: 50px;
        padding-bottom: 100px; /* Padding bawah besar untuk area overlap */
        position: relative;
        overflow: hidden;
        margin-top: -1.5rem; /* Kompensasi padding container dari layout utama jika ada */
        border-radius: 0 0 40px 40px;
    }
    
    .header-pattern {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(#ffffff 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.1;
    }

    /* Content Container & Card Styling */
    .content-container { 
        position: relative; 
        z-index: 10; /* Memastikan card di DEPAN header */
        margin-top: -60px; /* Nilai negatif untuk menaikkan card (efek overlap) */
    }

    .custom-card {
        border: none;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* Table Styling (Sama seperti Manajemen Barang) */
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

    /* Button Styling */
    .btn-theme-primary {
        background-color: #800000;
        border-color: #800000;
        color: white;
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .btn-theme-primary:hover {
        background-color: #6a0000;
        border-color: #6a0000;
    }

    .btn-sm-action {
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 0.8rem;
    }
    
    /* Pagination Styling */
    .page-link { color: #800000; }
    .page-item.active .page-link { background-color: #800000; border-color: #800000; color: white; }
</style>

{{-- 1. Header Section --}}
<div class="admin-header">
    <div class="header-pattern"></div>
    <div class="container position-relative z-1">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-map-marker-alt me-2"></i> Manajemen Lokasi</h2>
                <p class="mb-0 opacity-75">Kelola daftar lokasi/area tempat barang ditemukan atau hilang.</p>
            </div>
            <div>
                <a href="{{ route('admin.locations.create') }}" class="btn btn-theme-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Lokasi
                </a>
            </div>
        </div>
    </div>
</div>

{{-- 2. Content Section (Overlap) --}}
<div class="container content-container pb-5">

    {{-- Table Card --}}
    <div class="custom-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 5%;">ID</th>
                            <th>Nama Lokasi</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 15%;">Jml Item</th>
                            <th class="text-end pe-4" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locations as $location)
                            <tr>
                                <td class="ps-4">{{ $location->id }}</td>
                                <td class="fw-bold text-dark">{{ $location->name }}</td>
                                <td class="text-muted">{{ Str::limit($location->description ?? 'Tidak ada deskripsi', 80) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark fw-bold border">
                                        {{ $location->items_count }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.locations.edit', $location) }}" class="btn btn-sm btn-warning btn-sm-action" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-sm-action rounded-end" onclick="return confirm('Apakah Anda yakin ingin menghapus lokasi {{ $location->name }}? Semua barang yang terasosiasi dengan lokasi ini akan kehilangan lokasinya.')" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="opacity-50 mb-3">
                                        <i class="fas fa-map-marker-slash fa-3x text-secondary"></i>
                                    </div>
                                    <h6 class="text-muted">Belum ada data lokasi yang terdaftar.</h6>
                                    <a href="{{ route('admin.locations.create') }}" class="btn btn-sm btn-outline-primary mt-2">Buat Lokasi Baru</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($locations->hasPages())
                <div class="p-3 border-top">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection