@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Jadwal Belajar & Tenggat Tugas 📅</h4>
        <p class="text-muted small mb-0">Atur waktu belajarmu agar tidak melewatkan materi dan kuis terbaru.</p>
    </div>
    <span class="glass-pill px-3 py-2 small fw-bold text-dark">
        <i class="bi bi-calendar3 text-primary me-1"></i> {{ date('l, d M Y') }}
    </span>
</div>

<div class="row g-4">
    <!-- Kolom Jadwal Mingguan -->
    <div class="col-lg-8">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3">Jadwal Mata Pelajaran Minggu Ini</h5>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-muted">
                            <th>Hari & Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Dosen Pengajar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="fw-bold">Senin</div>
                                <div class="text-muted small">08:00 - 10:30 WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">Bahasa Pemrograman</div>
                                <div class="text-muted small">Lab Komputer 1 / Online</div>
                            </td>
                            <td class="small fw-semibold">Ahmad Zaki, M.Kom</td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Selesai</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="fw-bold">Selasa</div>
                                <div class="text-muted small">10:30 - 13:00 WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">Desain Grafis & UI/UX</div>
                                <div class="text-muted small">Ruang Multimedia</div>
                            </td>
                            <td class="small fw-semibold">Ahmad Zaki, M.Kom</td>
                            <td><span class="badge bg-primary rounded-pill px-3 py-2">Hari Ini</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="fw-bold">Kamis</div>
                                <div class="text-muted small">13:30 - 16:00 WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">Basis Data Lanjut</div>
                                <div class="text-muted small">Lab Komputer 2</div>
                            </td>
                            <td class="small fw-semibold">Ahmad Zaki, M.Kom</td>
                            <td><span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2">Akan Datang</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Pengingat Deadline -->
    <div class="col-lg-4">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Pengingat Deadline ⏰</h5>

            <div class="p-3 rounded-4 mb-3" style="background: #fef2f2; border-left: 4px solid #ef4444;">
                <div class="d-flex justify-content-between small fw-bold text-danger mb-1">
                    <span>Besok, 23:59 WIB</span>
                    <span>Urgent</span>
                </div>
                <div class="fw-bold text-dark small">Tugas 1: Web Responsive Bootstrap</div>
                <a href="{{ route('kuis.index') }}" class="text-danger small fw-semibold text-decoration-none">Kerjakan sekarang →</a>
            </div>

            <div class="p-3 rounded-4" style="background: #eff6ff; border-left: 4px solid #3b82f6;">
                <div class="d-flex justify-content-between small fw-bold text-primary mb-1">
                    <span>Jumat, 17:00 WIB</span>
                    <span>Kuis</span>
                </div>
                <div class="fw-bold text-dark small">Kuis Evaluasi HTML5 & Laravel</div>
                <a href="{{ route('kuis.index') }}" class="text-primary small fw-semibold text-decoration-none">Lihat detail →</a>
            </div>
        </div>
    </div>
</div>
@endsection