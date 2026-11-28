@extends('layouts.app')

@section('title', 'Ajukan Klaim')

@section('content')

{{-- Custom CSS --}}
<style>
    :root {
        --primary-color: #800000;
        --bg-light: #f8f9fa;
    }

    body {
        background-color: var(--bg-light);
    }

    .claim-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        background: white;
    }

    .claim-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #2c3e50 100%);
        padding: 20px;
        color: white;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-box {
        background: #fff5f5;
        border-left: 4px solid var(--primary-color);
        padding: 15px 20px;
        border-radius: 10px;
    }

    .btn-submit {
        background-color: var(--primary-color);
        border: none;
        padding: 12px;
        border-radius: 50px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-submit:hover {
        background-color: #5a0000;
        transform: translateY(-3px);
    }

    .btn-cancel {
        border-radius: 50px;
        padding: 12px;
        font-weight: 600;
    }
</style>

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card claim-card">

                {{-- HEADER --}}
                <div class="claim-header">
                    <i class="fas fa-hand-paper fa-lg"></i>
                    <span>Ajukan Klaim Barang</span>
                </div>

                {{-- BODY --}}
                <div class="card-body p-4">

                    <div class="info-box mb-4 shadow-sm">
                        <strong class="text-dark d-block mb-1">Barang: </strong> {{ $item->title }} <br>
                        <strong class="text-dark d-block mt-2 mb-1">Kategori: </strong> {{ $item->category->name }}
                    </div>

                    <form action="{{ route('claims.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="item_id" value="{{ $item->id }}">

                        {{-- Deskripsi Klaim --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Klaim <span class="text-danger">*</span></label>
                            <textarea 
                                name="description" 
                                rows="4" 
                                class="form-control rounded-3 shadow-sm @error('description') is-invalid @enderror"
                                placeholder="Jelaskan mengapa barang ini milik Anda..."
                                required>{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Bukti Kepemilikan (Gambar opsional) --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Kepemilikan (opsional, berupa gambar)</label>
                            <input 
                                type="file" 
                                name="proof" 
                                class="form-control rounded-3 shadow-sm @error('proof') is-invalid @enderror"
                                accept="image/*">

                            @error('proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-grid gap-3 mt-4">
                            <button type="submit" class="btn btn-submit text-white">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Klaim
                            </button>

                            <a href="{{ route('items.show', $item) }}" class="btn btn-secondary btn-cancel">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
