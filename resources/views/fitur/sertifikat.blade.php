@extends('layouts.app')

@push('styles')
<style>
    .certificate-frame {
        border: 8px double #4318ff;
        background: linear-gradient(135deg, #ffffff 0%, #f5f3ff 100%);
        border-radius: 20px;
        padding: 2.5rem;
        position: relative;
        text-align: center;
    }
    .badge-item {
        background: rgba(255, 255, 255, 0.75);
        border-radius: 18px;
        padding: 1.25rem;
        text-align: center;
        border: 1px solid rgba(255,255,255,0.9);
        transition: transform 0.2s;
    }
    .badge-item:hover {
        transform: translateY(-4px);
    }
    @media print {
        body * { visibility: hidden; }
        #sertifikatCetak, #sertifikatCetak * { visibility: visible; }
        #sertifikatCetak {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Sertifikat & Prestasi Siswa 🏆</h4>
    <p class="text-muted small mb-0">Kumpulkan lencana keaktifan dan unduh sertifikat kelulusan modul pembelajaran.</p>
</div>

<!-- Koleksi Lencana / Badges -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="badge-item shadow-sm">
            <div class="fs-1 mb-2">🔥</div>
            <div class="fw-bold small">Rajin Belajar</div>
            <div class="text-muted" style="font-size: 0.72rem;">Login 5 hari beruntun</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="badge-item shadow-sm">
            <div class="fs-1 mb-2">⚡</div>
            <div class="fw-bold small">Fast Learner</div>
            <div class="text-muted" style="font-size: 0.72rem;">Selesai modul < 24 jam</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="badge-item shadow-sm">
            <div class="fs-1 mb-2">🥇</div>
            <div class="fw-bold small">Top 1 Kelas</div>
            <div class="text-muted" style="font-size: 0.72rem;">Peringkat #1 Leaderboard</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="badge-item shadow-sm opacity-50">
            <div class="fs-1 mb-2">🔒</div>
            <div class="fw-bold small">Master Koding</div>
            <div class="text-muted" style="font-size: 0.72rem;">Selesaikan 10 kuis</div>
        </div>
    </div>
</div>

<!-- Preview Sertifikat Resmi -->
<div class="card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Sertifikat Kelulusan Modul</h5>
        <button class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div id="sertifikatCetak" class="certificate-frame">
        <div class="text-primary fw-bold small text-uppercase tracking-wider mb-2">E-MATERI LEARNING SYSTEM</div>
        <h2 class="fw-bold text-dark mb-1" style="font-family: Georgia, serif;">SERTIFIKAT PENGHARGAAN</h2>
        <p class="text-muted small mb-4">Diberikan dengan bangga kepada:</p>

        <h3 class="fw-bold text-primary border-bottom border-2 d-inline-block px-5 pb-2 mb-3">
            {{ auth()->user()->name ?? 'Muhammad Ibrahim' }}
        </h3>

        <p class="text-dark mx-auto mb-4" style="max-width: 560px; font-size: 0.92rem;">
            Telah menyelesaikan seluruh rangkaian materi praktikum dan evaluasi pada mata pelajaran
            <strong>Bahasa Pemrograman (Bootstrap & Web Responsive)</strong> dengan predikat <strong>Sangat Memuaskan</strong>.
        </p>

        <div class="d-flex justify-content-around align-items-end pt-3">
            <div>
                <div class="text-muted small">Tanggal Terbit</div>
                <div class="fw-bold small">{{ date('d F Y') }}</div>
            </div>
            <div>
                <div class="fs-3 text-warning"><i class="bi bi-patch-check-fill"></i></div>
                <div class="text-muted" style="font-size: 0.7rem;">Terverifikasi Sistem</div>
            </div>
            <div>
                <div class="fw-bold small border-bottom pb-1">Ahmad Zaki, M.Kom</div>
                <div class="text-muted small">Dosen Pengajar</div>
            </div>
        </div>
    </div>
</div>
@endsection