@extends('layouts.app')

@section('title', 'Manajemen Klaim - Admin')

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

    /* Table Styling (Sama seperti Manajemen Barang & Lokasi) */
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
    
    /* Pagination Styling */
    .page-link { color: #800000; }
    .page-item.active .page-link { background-color: #800000; border-color: #800000; color: white; }
    
    /* Custom Badge */
    .badge-status {
        padding: 6px 12px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    
    /* Button Action Styling */
    .btn-sm-action {
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 0.8rem;
    }

    /* Modal Styling */
    .modal-content.custom-card {
        border-radius: 15px;
    }
    .btn-close-white {
        filter: invert(1);
    }
</style>

{{-- 1. Header Section --}}
<div class="admin-header">
    <div class="header-pattern"></div>
    <div class="container position-relative z-1">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-handshake me-2"></i> Manajemen Klaim</h2>
                <p class="mb-0 opacity-75">Kelola dan verifikasi permintaan klaim barang hilang/ditemukan.</p>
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
                <table class="table table-custom table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 5%;">ID</th>
                            <th>Barang</th>
                            <th>Pengklaim</th>
                            <th>Deskripsi Klaim</th>
                            <th class="text-center">Bukti</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="width: 15%;">Aksi</th> {{-- Kolom Aksi DIKEMBALIKAN --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($claims as $claim)
                            <tr>
                                <td class="ps-4">{{ $claim->id }}</td>

                                {{-- Nama barang --}}
                                <td>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 150px;">
                                        {{ Str::limit($claim->item->title ?? 'Item Dihapus', 30) }}
                                    </div>
                                </td>

                                {{-- User pengklaim --}}
                                <td>
                                    <div class="small fw-bold">{{ $claim->user->name }}</div>
                                    <div class="small text-muted" style="font-size: 0.75rem;">{{ $claim->user->email }}</div>
                                </td>

                                {{-- Deskripsi klaim --}}
                                <td class="text-muted small">{{ Str::limit($claim->description, 50) }}</td>

                                {{-- Bukti Klaim --}}
                                <td class="text-center">
                                    @if($claim->proof)
                                    <a href="{{ route('admin.claims.proof', $claim->id) }}"  class="btn btn-sm btn-info rounded-pill" style="padding: 5px 10px; font-size: 0.8rem;">
                                        <i class="fas fa-eye me-1"></i> Lihat Bukti
                                    </a>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Status Klaim --}}
                                <td class="text-center">
                                    @php
                                        $statusColor = match($claim->status) {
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
                                    <span class="badge bg-{{ $statusColor }} badge-status">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="text-end pe-4">
                                    @if($claim->status === 'pending')
                                        <div class="btn-group">
                                            {{-- APPROVE --}}
                                            <button class="btn btn-sm btn-success btn-sm-action rounded-start" data-bs-toggle="modal" data-bs-target="#approveModal{{ $claim->id }}" title="Setujui Klaim">
                                                <i class="fas fa-check"></i>
                                            </button>

                                            {{-- REJECT --}}
                                            <button class="btn btn-sm btn-danger btn-sm-action rounded-end" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $claim->id }}" title="Tolak Klaim">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @else
                                        {{-- Jika klaim sudah selesai --}}
                                        <button class="btn btn-sm btn-outline-secondary btn-sm-action" data-bs-toggle="modal" data-bs-target="#notesModal{{ $claim->id }}">
                                            Catatan
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="opacity-50 mb-3">
                                        <i class="fas fa-clipboard-list fa-3x text-secondary"></i>
                                    </div>
                                    <h6 class="text-muted">Tidak ada data klaim yang ditemukan.</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($claims->hasPages())
                <div class="p-3 border-top">
                    {{ $claims->links() }}
                </div>
            @endif
        </div>
    </div>
</div>


{{-- MODAL DEFINITIONS (Diposisikan di luar content-container atau di akhir section) --}}
@foreach($claims as $claim)
    @php
        $statusColor = match($claim->status) {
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

    {{-- MODAL APPROVE --}}
    <div class="modal fade" id="approveModal{{ $claim->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content custom-card">
                <form action="{{ route('admin.claims.approve', $claim) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header bg-success text-white border-0">
                        <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i> Setujui Klaim</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p>Anda akan menyetujui klaim dari **{{ $claim->user->name }}** untuk barang **{{ $claim->item->title ?? 'Item Dihapus' }}**.</p>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Catatan Admin (Opsional)</label>
                            <textarea name="admin_notes" rows="3" class="form-control" placeholder="Tuliskan pesan konfirmasi atau detail penyerahan."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4">Setujui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL REJECT --}}
    <div class="modal fade" id="rejectModal{{ $claim->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content custom-card">
                <form action="{{ route('admin.claims.reject', $claim) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header bg-danger text-white border-0">
                        <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i> Tolak Klaim</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p>Anda akan menolak klaim ini. Harap berikan alasan penolakan.</p>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Alasan Penolakan (Wajib)</label>
                            <textarea name="admin_notes" rows="3" class="form-control" placeholder="Jelaskan alasan klaim ini ditolak." required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    {{-- MODAL NOTES (Jika Sudah Selesai) --}}
    <div class="modal fade" id="notesModal{{ $claim->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content custom-card">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i> Catatan Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1 fw-bold">Status:</p>
                    <p>
                        <span class="badge bg-{{ $statusColor }} badge-status">{{ $statusLabel }}</span>
                    </p>
                    <p class="mb-1 fw-bold">Catatan:</p>
                    <p class="alert alert-light border small">{{ $claim->admin_notes ?: 'Tidak ada catatan.' }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection