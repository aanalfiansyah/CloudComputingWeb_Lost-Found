@extends('layouts.app')

@section('title', 'Manajemen Lokasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-map-marker-alt"></i> Manajemen Lokasi</h2>
    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Lokasi
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="80">ID</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th width="120" class="text-center">Jumlah Item</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations as $location)
                        <tr>
                            <td>{{ $location->id }}</td>
                            <td><strong>{{ $location->name }}</strong></td>
                            <td>{{ Str::limit($location->description, 60) ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $location->items_count }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.locations.edit', $location) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus lokasi ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Belum ada lokasi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $locations->links() }}
        </div>
    </div>
</div>
@endsection