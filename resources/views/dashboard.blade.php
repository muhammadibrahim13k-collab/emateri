@extends('layouts.app')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-modern p-4">
            <span class="text-muted small fw-semibold">Total Mata Pelajaran</span>
            <h2 class="fw-bold mt-2 mb-0 text-primary">{{ $totalMapel }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modern p-4">
            <span class="text-muted small fw-semibold">Total Dokumen Materi</span>
            <h2 class="fw-bold mt-2 mb-0 text-success">{{ $totalMateri }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modern p-4">
            <span class="text-muted small fw-semibold">Kategori Materi</span>
            <h2 class="fw-bold mt-2 mb-0 text-warning">{{ $totalKategori }}</h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Statistik Materi per Mata Pelajaran</h5>
            <canvas id="materiChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Materi Terbaru Diunggah</h5>
            <ul class="list-group list-group-flush">
                @forelse($materiTerbaru as $m)
                <li class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $m->judul }}</h6>
                        <small class="text-muted">{{ $m->mataPelajaran->nama_mapel }}</small>
                    </div>
                    <span class="badge bg-{{ $m->kategori->warna_badge }} rounded-pill">{{ $m->kategori->nama_kategori }}</span>
                </li>
                @empty
                <p class="text-muted small">Belum ada materi yang diunggah.</p>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('materiChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData->pluck('nama_mapel')) !!},
            datasets: [{
                label: 'Jumlah Materi',
                data: {!! json_encode($chartData->pluck('materis_count')) !!},
                backgroundColor: '#4318ff',
                borderRadius: 8
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
</script>
@endpush