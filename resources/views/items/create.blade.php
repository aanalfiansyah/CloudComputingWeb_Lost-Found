@extends('layouts.app')

@section('title', 'Buat Laporan Baru')

@section('content')

<style>
    :root {
        --primary-color: #800000;
        --primary-gradient: linear-gradient(135deg, #800000 0%, #500000 100%);
        --secondary-bg: #f8f9fc;
        --input-bg: #fcfcfc;
        --border-radius: 20px;
    }

    body {
        background-color: var(--secondary-bg);
    }

    /* Main Card Container */
    .modern-card {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
        background: white;
        margin-top: 20px;
    }

    /* KIRI: Sidebar Visual */
    .visual-side {
        background: var(--primary-gradient);
        color: white;
        padding: 60px 40px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Pattern Background (Hiasan) */
    .visual-side::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        z-index: 1;
    }
    .visual-side::after {
        content: '';
        position: absolute;
        bottom: -100px;
        left: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        z-index: 1;
    }

    .visual-content {
        position: relative;
        z-index: 2;
    }

    .visual-icon {
        font-size: 4rem;
        background: rgba(255,255,255,0.2);
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 24px;
        margin-bottom: 30px;
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }

    /* KANAN: Form Area */
    .form-side {
        padding: 50px;
        background: white;
    }

    /* Custom Radio Selector (Pill Style) */
    .type-selector-wrapper {
        background: #f1f3f5;
        padding: 6px;
        border-radius: 15px;
        display: flex;
        margin-bottom: 30px;
    }

    .type-radio {
        display: none;
    }

    .type-label {
        flex: 1;
        text-align: center;
        padding: 12px;
        cursor: pointer;
        border-radius: 12px;
        font-weight: 600;
        color: #6c757d;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* Efek saat dipilih */
    .type-radio:checked + .type-label {
        background: white;
        color: var(--primary-color);
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transform: scale(1.02);
    }

    /* Input Fields Styling */
    .form-floating > .form-control,
    .form-floating > .form-select {
        border: 2px solid #eee;
        border-radius: 12px;
        background-color: var(--input-bg);
        height: calc(3.5rem + 2px);
    }

    .form-floating > .form-control:focus,
    .form-floating > .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: none;
        background-color: white;
    }

    .form-floating > label {
        color: #999;
    }

    /* Upload Area */
    .upload-zone {
        border: 2px dashed #e0e0e0;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        transition: 0.3s;
        background: #fafafa;
        cursor: pointer;
        position: relative;
    }

    .upload-zone:hover {
        border-color: var(--primary-color);
        background: #fffcfc;
    }

    .preview-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        display: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* Buttons */
    .btn-primary-custom {
        background: var(--primary-color);
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 700;
        width: 100%;
        color: white;
        box-shadow: 0 10px 20px rgba(128, 0, 0, 0.2);
        transition: all 0.3s;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(128, 0, 0, 0.3);
        background: #600000;
        color: white;
    }

    @media (max-width: 992px) {
        .visual-side { padding: 40px; text-align: center; }
        .visual-icon { margin: 0 auto 20px; }
        .form-side { padding: 30px; }
    }
</style>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            
            <div class="modern-card">
                <div class="row g-0">
                    
                    {{-- SIDEBAR KIRI (Visual) --}}
                    <div class="col-lg-4 visual-side">
                        <div class="visual-content">
                            <div class="visual-icon">
                                <i class="fas fa-search-location"></i>
                            </div>
                            <h2 class="fw-bold mb-3">Pusat Laporan</h2>
                            <p class="opacity-75 mb-4" style="line-height: 1.6;">
                                Bantu Teman kita dengan melaporkan barang yang hilang atau yang Anda temukan. Detail kecil sangat berarti.
                            </p>
                            
                            <div class="d-none d-lg-block mt-4">
                                <small class="text-white-50 text-uppercase fw-bold ls-1">Tips:</small>
                                <ul class="list-unstyled mt-2 opacity-75 small">
                                    <li class="mb-2"><i class="fas fa-check-circle me-2"></i> Gunakan foto yang jelas</li>
                                    <li class="mb-2"><i class="fas fa-check-circle me-2"></i> Berikan ciri khusus barang</li>
                                    <li><i class="fas fa-check-circle me-2"></i> Pastikan lokasi akurat</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- SISI KANAN (Form) --}}
                    <div class="col-lg-8 form-side">
                        <h4 class="fw-bold mb-4 text-dark">Isi Detail Laporan</h4>

                        <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- Custom Toggle Switch untuk Tipe --}}
                            <div class="type-selector-wrapper">
                                <input type="radio" class="type-radio" name="type" id="opt_lost" value="lost" {{ old('type') == 'lost' ? 'checked' : '' }} required>
                                <label class="type-label" for="opt_lost">
                                    <i class="fas fa-search"></i> Barang Hilang
                                </label>

                                <input type="radio" class="type-radio" name="type" id="opt_found" value="found" {{ old('type') == 'found' ? 'checked' : '' }}>
                                <label class="type-label" for="opt_found">
                                    <i class="fas fa-hand-holding"></i> Barang Ditemukan
                                </label>
                            </div>
                            @error('type') <div class="text-danger small mt-n3 mb-3">{{ $message }}</div> @enderror

                            {{-- Judul --}}
                            <div class="form-floating mb-3">
                                <input type="text" name="title" class="form-control" id="floatingTitle" placeholder="Judul" value="{{ old('title') }}" required>
                                <label for="floatingTitle">Apa nama barangnya?</label>
                            </div>
                            @error('title') <div class="text-danger small mb-3">{{ $message }}</div> @enderror

                            {{-- Grid Kategori & Tanggal --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="category_id" class="form-select" id="floatingCat" required>
                                            <option value="" selected disabled>Pilih</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="floatingCat">Kategori</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" name="date" class="form-control" id="floatingDate" value="{{ old('date') }}" required>
                                        <label for="floatingDate">Tanggal Kejadian</label>
                                    </div>
                                </div>
                            </div>

                            {{-- Lokasi --}}
                            <div class="form-floating mb-3">
                                <select name="location_id" class="form-select" id="floatingLoc">
                                    <option value="">Tidak tahu / Lainnya</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="floatingLoc">Lokasi Kejadian</label>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="form-floating mb-4">
                                <textarea name="description" class="form-control" placeholder="Deskripsi" id="floatingDesc" style="height: 120px" required>{{ old('description') }}</textarea>
                                <label for="floatingDesc">Ceritakan detail barang (Ciri-ciri, isi, dll)</label>
                            </div>

                            {{-- Upload Foto Elegan --}}
                            <div class="mb-4">
                                <label class="fw-bold mb-2 text-muted small text-uppercase">Foto Pendukung</label>
                                <div class="upload-zone" onclick="document.getElementById('uploadInput').click()">
                                    <input type="file" name="image" id="uploadInput" hidden accept="image/*" onchange="handlePreview(event)">
                                    
                                    <div id="placeholder-content">
                                        <div class="mb-2">
                                            <i class="fas fa-camera fa-2x text-muted opacity-50"></i>
                                        </div>
                                        <span class="text-muted fw-semibold">Klik untuk upload foto</span>
                                        <div class="small text-muted opacity-75 mt-1">Maksimal 2MB (JPG/PNG)</div>
                                    </div>
                                    
                                    <img id="image-preview" class="preview-img mx-auto">
                                </div>
                            </div>

                            <div class="row align-items-center mt-4">
                                <div class="col-4">
                                    <a href="{{ route('items.my-reports') }}" class="text-decoration-none text-muted fw-bold">
                                        <i class="fas fa-arrow-left me-1"></i> Batal
                                    </a>
                                </div>
                                <div class="col-8">
                                    <button type="submit" class="btn-primary-custom">
                                        Kirim Laporan <i class="fas fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div> {{-- End Form Side --}}
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function handlePreview(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('placeholder-content');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection