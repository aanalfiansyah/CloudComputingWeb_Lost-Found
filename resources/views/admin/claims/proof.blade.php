@extends('layouts.app')

@section('title', 'Bukti Klaim - Admin')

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

    /* Button Styling */
    .btn-theme-secondary {
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: bold;
    }
</style>

{{-- 1. Header Section --}}
<div class="admin-header">
    <div class="header-pattern"></div>
    <div class="container position-relative z-1">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-eye me-2"></i> Bukti Klaim</h2>
                <p class="mb-0 opacity-75">Review bukti klaim untuk: {{ $claim->item->title ?? 'Barang Dihapus' }}</p>
            </div>
        </div>
    </div>
</div>

{{-- 2. Content Section (Overlap) --}}
<div class="container content-container pb-5">
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="card-body">
                    <h5 class="mb-1 fw-bold text-dark">Informasi Klaim</h5>
                    <p class="small text-muted mb-3">ID Klaim: #{{ $claim->id }} | Status: {{ ucfirst($claim->status) }}</p>
                    <hr>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <p class="mb-1 small fw-bold text-muted">BARANG YANG DIKLAIM:</p>
                            <h6 class="fw-bold text-danger">{{ $claim->item->title ?? 'Barang Dihapus' }}</h6>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 small fw-bold text-muted">PENGKLAIM:</p>
                            <h6 class="fw-bold text-primary">{{ $claim->user->name }}</h6>
                            <p class="small text-muted mb-0">{{ $claim->user->email }}</p>
                        </div>
                    </div>

                    <p class="mb-2 small fw-bold text-muted">BUKTI YANG DILAMPIRKAN:</p>
                    <div class="border rounded p-3 text-center bg-light">
                        @if($claim->proof)
                            {{-- Asumsi $claim->proof adalah path gambar yang disimpan di storage --}}
                            <img src="{{ asset('storage/' . $claim->proof) }}" class="img-fluid rounded shadow-sm" style="max-height: 500px; object-fit: contain;" alt="Bukti Klaim">
                            <p class="mt-3 mb-0 small text-muted">
                                <i class="fas fa-image me-1"></i> File: {{ $claim->proof }}
                            </p>
                        @else
                            <i class="fas fa-times-circle fa-2x text-danger opacity-50 mb-2"></i>
                            <p class="text-muted mb-0">Tidak ada bukti visual yang dilampirkan.</p>
                        @endif
                    </div>
                    
                    <p class="mt-4 mb-2 small fw-bold text-muted">DESKRIPSI KLAIM:</p>
                    <p class="alert alert-info border-info small">{{ $claim->description }}</p>

                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('admin.claims.index') }}" class="btn btn-theme-secondary btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Manajemen Klaim
                </a>
            </div>
        </div>
    </div>
</div>
@endsection