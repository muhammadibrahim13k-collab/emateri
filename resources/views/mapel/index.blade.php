@extends('layouts.app')
@section('content')
<div class="card card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Data Mata Pelajaran</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMapelModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
        </button>
    </div>

    <form method="GET" class="mb-3 d-flex gap-2" style="max-width: 350px;">
        <input type="text" name="search" class="form-control rounded-3" placeholder="Cari kode / nama mapel..." value="{{ request('search') }}">
        <button class="btn btn-dark rounded-3">Cari</button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapels as $mapel)
                <tr>
                    <td><span class="badge bg-light text-primary border">{{ $mapel->kode_mapel }}</span></td>
                    <td class="fw-semibold">{{ $mapel->nama_mapel }}</td>
                    <td>{{ $mapel->kelas }}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-warning rounded-3" data-bs-toggle="modal" data-bs-target="#editMapel{{ $mapel->id }}"><i class="bi bi-pencil"></i></button>
                        <form action="{{ route('mapel.destroy', $mapel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mapel ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger rounded-3"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editMapel{{ $mapel->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('mapel.update', $mapel->id) }}" method="POST" class="modal-content rounded-4">
                            @csrf @method('PUT')
                            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Mata Pelajaran</h5></div>
                            <div class="modal-body">
                                <div class="mb-3"><label>Kode Mapel</label><input type="text" name="kode_mapel" class="form-control" value="{{ $mapel->kode_mapel }}" required></div>
                                <div class="mb-3"><label>Nama Mapel</label><input type="text" name="nama_mapel" class="form-control" value="{{ $mapel->nama_mapel }}" required></div>
                                <div class="mb-3"><label>Kelas</label><input type="text" name="kelas" class="form-control" value="{{ $mapel->kelas }}" required></div>
                            </div>
                            <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
                        </form>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada data mata pelajaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $mapels->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addMapelModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('mapel.store') }}" method="POST" class="modal-content rounded-4">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Mata Pelajaran</h5></div>
            <div class="modal-body">
                <div class="mb-3"><label>Kode Mapel</label><input type="text" name="kode_mapel" class="form-control" placeholder="Contoh: PTIK-501" required></div>
                <div class="mb-3"><label>Nama Mapel</label><input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Pemrograman Web" required></div>
                <div class="mb-3"><label>Kelas</label><input type="text" name="kelas" class="form-control" placeholder="Contoh: PTIK 5A" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
@endsection