@extends('layouts.app')

@section('title', 'Edit Lokasi - Admin')

@section('content')
<style>
    /* Header Gradient & Layout (Sama seperti halaman Tambah Lokasi & Manajemen Barang) */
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
        margin-top: -60px; /* Nilai negatif yang lebih besar untuk menaikkan card (efek overlap) */
    }

    .custom-card {
        border: none;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .custom-card .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        font-weight: bold;
        color: #800000;
        border-radius: 15px 15px 0 0;
        padding: 1.25rem;
    }

    /* Form & Input Styling */
    .form-control, .form-select {
        border-radius: 10px;
        padding: 10px 15px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #800000;
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1);
    }

    /* Button Styling */
    .btn-theme-primary {
        background-color: #800000;
        border-color: #800000;
        color: white;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .btn-theme-primary:hover {
        background-color: #6a0000;
        border-color: #6a0000;
    }
</style>

{{-- 1. Header Section --}}
<div class="admin-header">
    <div class="header-pattern"></div>
    <div class="container position-relative z-1">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-edit me-2"></i> Edit Lokasi</h2>
                <p class="mb-0 opacity-75">Ubah detail untuk lokasi: {{ $location->name }}</p>
            </div>
        </div>
    </div>
</div>

{{-- 2. Content Section (Overlap) --}}
<div class="container content-container pb-5">

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="custom-card">
                <div class="card-header">
                    <h5 class="mb-0">Formulir Edit Lokasi</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.locations.update', $location) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Nama Lokasi <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Gedung A Lantai 3" value="{{ old('name', $location->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">Deskripsi (Opsional)</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Informasi detail mengenai lokasi ini, misal: Area kantin/musholla">{{ old('description', $location->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.locations.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-theme-primary px-4">
                                <i class="fas fa-upload me-1"></i> Update Lokasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection