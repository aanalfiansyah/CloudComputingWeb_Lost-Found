@extends('layouts.app')

@section('title', 'Edit Laporan')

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

    /* Custom Radio Selector */
    .type-selector-wrapper {
        background: #f1f3f5;
        padding: 6px;
        border-radius: 15px;
        display: flex;
        margin-bottom: 30px;
    }

    .type-radio { display: none; }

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

    .type-radio:checked + .type-label {
        background: white;
        color: var(--primary-color);
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transform: scale(1.02);
    }

    /* Input Styling */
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

    .form-floating > label { color: #999; }

    /* Upload Area */
    .upload-zone {
        border: 2px dashed #e0e0e0;
        border-radius: 16px;
        padding: 20px;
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
        background: #600000;
        color: white;
    }

    .current-photo-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        backdrop-filter: blur(4px);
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
                                <i class="fas fa-edit"></i>
                            </div>
                            <h2 class="fw-bold mb-3">Edit Laporan</h2>
                            <p class="opacity-75 mb-4" style="line-height: 1.6;">
                                Ada kesalahan data atau perkembangan terbaru? Perbarui detail laporan Anda di sini agar informasi tetap akurat.
                            </p>
                        </div>
                    </div>

                    {{-- SISI KANAN (Form) --}}
                    <div class="col-lg-8 form-side">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold text-dark m-0">Perbarui Informasi</h4>
                            <span class="badge bg-light text-dark border">ID: #{{ $item->id }}</span>
                        </div>

                        <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Tipe Laporan (Switch) --}}
                            <div class="type-selector-wrapper">
                                <input type="radio" class="type-radio" name="type" id="opt_lost" value="lost" 
                                    {{ old('type', $item->type) == 'lost' ? 'checked' : '' }} required>
                                <label class="type-label" for="opt_lost">
                                    <i class="fas fa-search"></i> Barang Hilang
                                </label>

                                <input type="radio" class="type-radio" name="type" id="opt_found" value="found" 
                                    {{ old('type', $item->type) == 'found' ? 'checked' : '' }}>
                                <label class="type-label" for="opt_found">
                                    <i class="fas fa-hand-holding"></i> Barang Ditemukan
                                </label>
                            </div>

                            {{-- Judul --}}
                            <div class="form-floating mb-3">
                                <input type="text" name="title" class="form-control" id="floatingTitle" placeholder="Judul" 
                                       value="{{ old('title', $item->title) }}" required>
                                <label for="floatingTitle">Apa nama barangnya?</label>
                            </div>
                            @error('title') <div class="text-danger small mb-3">{{ $message }}</div> @enderror

                            {{-- Grid Kategori & Tanggal --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="category_id" class="form-select" id="floatingCat" required>
                                            <option value="" disabled>Pilih</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                    {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="floatingCat">Kategori</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" name="date" class="form-control" id="floatingDate" 
                                               value="{{ old('date', $item->date instanceof \DateTime ? $item->date->format('Y-m-d') : $item->date) }}" required>
                                        <label for="floatingDate">Tanggal Kejadian</label>
                                    </div>
                                </div>
                            </div>

                            {{-- Lokasi --}}
                            <div class="form-floating mb-3">
                                <select name="location_id" class="form-select" id="floatingLoc">
                                    <option value="">Tidak tahu / Lainnya</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" 
                                            {{ old('location_id', $item->location_id) == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="floatingLoc">Lokasi Kejadian</label>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="form-floating mb-4">
                                <textarea name="description" class="form-control" placeholder="Deskripsi" id="floatingDesc" style="height: 120px" required>{{ old('description', $item->description) }}</textarea>
                                <label for="floatingDesc">Deskripsi Detail</label>
                            </div>

                            {{-- Upload Foto (Dengan Logic Preview Existing) --}}
                            <div class="mb-4">
                                <label class="fw-bold mb-2 text-muted small text-uppercase">Foto Barang</label>
                                <div class="upload-zone" onclick="document.getElementById('uploadInput').click()">
                                    <input type="file" name="image" id="uploadInput" hidden accept="image/*" onchange="handlePreview(event)">
                                    
                                    {{-- Container Preview --}}
                                    <div id="preview-container" style="{{ $item->image ? 'display:block' : 'display:none' }}">
                                        @if($item->image)
                                            <span class="current-photo-badge" id="badge-text">Foto Saat Ini</span>
                                            <img src="{{ asset('storage/' . $item->image) }}" id="image-preview" class="preview-img mx-auto">
                                        @else
                                            <img id="image-preview" class="preview-img mx-auto" style="display:none">
                                        @endif
                                    </div>

                                    {{-- Placeholder (Hanya muncul jika tidak ada gambar) --}}
                                    <div id="placeholder-content" style="{{ $item->image ? 'display:none' : 'display:block' }}">
                                        <div class="mb-2">
                                            <i class="fas fa-camera fa-2x text-muted opacity-50"></i>
                                        </div>
                                        <span class="text-muted fw-semibold">Klik untuk ganti foto</span>
                                        <div class="small text-muted opacity-75 mt-1">Biarkan kosong jika tidak ingin mengubah</div>
                                    </div>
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
                                        Simpan Perubahan <i class="fas fa-save ms-2"></i>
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
        const previewContainer = document.getElementById('preview-container');
        const placeholder = document.getElementById('placeholder-content');
        const badge = document.getElementById('badge-text');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                previewContainer.style.display = 'block';
                placeholder.style.display = 'none';
                
                // Ubah teks badge jika user mengupload foto baru
                if(badge) badge.innerText = "Foto Baru Dipilih";
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection