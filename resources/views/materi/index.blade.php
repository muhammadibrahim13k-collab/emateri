@extends('layouts.app')
@section('content')
<div class="card card-modern p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h5 class="fw-bold mb-0">Daftar Materi Pembelajaran</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('materi.pdf') }}" class="btn btn-danger rounded-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMateriModal">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Materi
            </button>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control rounded-3" placeholder="Cari judul materi..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="mapel_id" class="form-select rounded-3">
                <option value="">-- Semua Mata Pelajaran --</option>
                @foreach($mapels as $mp)
                    <option value="{{ $mp->id }}" {{ request('mapel_id') == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="kategori_id" class="form-select rounded-3">
                <option value="">-- Semua Kategori --</option>
                @foreach($kategoris as $kt)
                    <option value="{{ $kt->id }}" {{ request('kategori_id') == $kt->id ? 'selected' : '' }}>{{ $kt->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-dark w-100 rounded-3">Filter</button>
            <a href="{{ route('materi.index') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
        </div>
    </form>

    <div class="row g-4">
        @forelse($materis as $materi)
        <div class="col-md-4">
            <div class="card h-100 border rounded-4 p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-{{ $materi->kategori->warna_badge }} rounded-pill">{{ $materi->kategori->nama_kategori }}</span>
                    <small class="text-muted">{{ $materi->created_at->format('d M Y') }}</small>
                </div>
                <h6 class="fw-bold mb-1">{{ $materi->judul }}</h6>
                <p class="text-primary small fw-semibold mb-2">{{ $materi->mataPelajaran->nama_mapel }} ({{ $materi->mataPelajaran->kelas }})</p>
                <p class="text-muted small flex-grow-1">{{ Str::limit($materi->deskripsi, 80) }}</p>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top gap-1">
                    <div class="d-flex gap-1">
                        <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-3">
                            <i class="bi bi-eye me-1"></i> Preview
                        </a>
                        <button type="button"
                                class="btn btn-sm btn-outline-dark rounded-3"
                                onclick="showQrModal('{{ addslashes($materi->judul) }}', '{{ asset('storage/' . $materi->file_path) }}')"
                                title="QR Code Materi">
                            <i class="bi bi-qr-code"></i>
                        </button>
                    </div>
                    <div>
                        <button class="btn btn-sm btn-warning rounded-3" data-bs-toggle="modal" data-bs-target="#editMateri{{ $materi->id }}"><i class="bi bi-pencil"></i></button>
                        <form action="{{ route('materi.destroy', $materi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus materi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger rounded-3"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editMateri{{ $materi->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4">
                    @csrf @method('PUT')
                    <div class="modal-header"><h5 class="modal-title fw-bold">Edit Materi</h5></div>
                    <div class="modal-body">
                        <div class="mb-3"><label>Judul Materi</label><input type="text" name="judul" class="form-control" value="{{ $materi->judul }}" required></div>
                        <div class="mb-3">
                            <label>Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" class="form-select" required>
                                @foreach($mapels as $mp)
                                    <option value="{{ $mp->id }}" {{ $materi->mata_pelajaran_id == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                @foreach($kategoris as $kt)
                                    <option value="{{ $kt->id }}" {{ $materi->kategori_id == $kt->id ? 'selected' : '' }}>{{ $kt->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2">{{ $materi->deskripsi }}</textarea></div>
                        <div class="mb-3"><label>Ganti File (Opsional - PDF/DOCX/PPTX)</label><input type="file" name="file_materi" class="form-control"></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">Belum ada materi yang ditemukan.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $materis->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Modal Upload Materi -->
<div class="modal fade" id="addMateriModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Upload Materi Baru</h5></div>
            <div class="modal-body">
                <div class="mb-3"><label>Judul Materi</label><input type="text" name="judul" class="form-control" required></div>
                <div class="mb-3">
                    <label>Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" class="form-select" required>
                        @foreach($mapels as $mp) <option value="{{ $mp->id }}">{{ $mp->nama_mapel }} ({{ $mp->kelas }})</option> @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        @foreach($kategoris as $kt) <option value="{{ $kt->id }}">{{ $kt->nama_kategori }}</option> @endforeach
                    </select>
                </div>
                <div class="mb-3"><label>Deskripsi Singkat</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label>File Dokumen (PDF/DOCX/PPTX, Max 5MB)</label><input type="file" name="file_materi" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Unggah Materi</button></div>
        </form>
    </div>
</div>

<!-- Modal QR Code Materi -->
<div class="modal fade" id="qrMateriModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-4 text-center p-3">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold w-100" id="qrJudulMateri">QR Code Materi</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex flex-column align-items-center">
                <div id="qrCanvasContainer" class="p-2 bg-white border rounded-3 mb-3"></div>
                <small class="text-muted">Scan QR untuk membuka dokumen materi</small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    function showQrModal(judul, fileUrl) {
        document.getElementById('qrJudulMateri').innerText = judul;
        const container = document.getElementById('qrCanvasContainer');
        container.innerHTML = '';

        new QRCode(container, {
            text: fileUrl,
            width: 170,
            height: 170
        });

        const modal = new bootstrap.Modal(document.getElementById('qrMateriModal'));
        modal.show();
    }
</script>
@endpush