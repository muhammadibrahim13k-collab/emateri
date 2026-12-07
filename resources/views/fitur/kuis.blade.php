@extends('layouts.app')

@push('styles')
<style>
    .modal-backdrop {
        z-index: 1040 !important;
    }
    .modal {
        z-index: 1055 !important;
    }
    .modal-dialog {
        z-index: 1060 !important;
        position: relative;
    }
    .modal-content.card-modern {
        background: #ffffff !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        transform: none !important;
    }
    .modal-content.card-modern:hover {
        transform: none !important;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tugas & Kuis Interaktif 🎯</h4>
        <p class="text-muted small mb-0">Kerjakan kuis untuk menguji pemahaman materi dan kumpulkan XP!</p>
    </div>
    <span class="glass-pill px-3 py-2 fw-bold text-primary small">
        <i class="bi bi-lightning-charge-fill text-warning"></i> Total Poin: <span id="xpDisplay">1,250</span> XP
    </span>
</div>

<!-- Daftar Kartu Kuis -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-modern p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between mb-3">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Bahasa Pemrograman</span>
                <span class="fw-bold text-warning small">Hingga +150 XP</span>
            </div>
            <h5 class="fw-bold">Kuis 1: Dasar HTML5 & Bootstrap 5</h5>
            <p class="text-muted small flex-grow-1">3 Soal Pilihan Ganda • Estimasi waktu 5 menit</p>
            <button type="button" class="btn btn-primary w-100 mt-2" onclick="mulaiKuis()">
                <i class="bi bi-play-fill me-1"></i> Mulai Kerjakan
            </button>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between mb-3">
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Praktikum Web</span>
                <span class="fw-bold text-warning small">+200 XP</span>
            </div>
            <h5 class="fw-bold">Tugas 1: Membuat Halaman Responsif</h5>
            <p class="text-muted small flex-grow-1">Upload file proyek atau link repository GitHub sebelum Jumat.</p>
            <button type="button" class="btn btn-outline-primary w-100 mt-2 rounded-3 fw-semibold" onclick="bukaModalTugas()">
                <i class="bi bi-upload me-1"></i> Kumpulkan Tugas
            </button>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between mb-3">
                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">Basis Data</span>
                <span class="badge bg-success rounded-pill px-3 py-2">Selesai (90)</span>
            </div>
            <h5 class="fw-bold">Kuis 2: Relasi Tabel & SQL Query</h5>
            <p class="text-muted small flex-grow-1">Kamu sudah menyelesaikan kuis ini dengan nilai sangat baik.</p>
            <button type="button" class="btn btn-light w-100 mt-2 rounded-3 fw-semibold text-muted" disabled>
                <i class="bi bi-check-circle-fill text-success me-1"></i> Sudah Dikerjakan
            </button>
        </div>
    </div>
</div>

<!-- Area Kuis Interaktif (Muncul saat tombol Mulai diklik) -->
<div id="areaKuis" class="card-modern p-4 d-none">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <h5 class="fw-bold mb-0 text-primary">Kuis: Dasar HTML5 & Bootstrap 5</h5>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="tutupKuis()">Tutup Kuis</button>
    </div>

    <form id="formKuis" onsubmit="hitungSkor(event)">
        <div class="mb-4">
            <p class="fw-bold mb-2">1. Class Bootstrap 5 manakah yang digunakan untuk membuat tata letak kartu memiliki sudut membulat besar?</p>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q1" value="0" required>
                <label class="form-check-label"><code>.card-square</code></label>
            </div>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q1" value="1">
                <label class="form-check-label"><code>.rounded-4</code></label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="q1" value="0">
                <label class="form-check-label"><code>.box-circle</code></label>
            </div>
        </div>

        <div class="mb-4">
            <p class="fw-bold mb-2">2. Sistem grid pada Bootstrap 5 membagi lebar layar menjadi berapa kolom utama?</p>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q2" value="1" required>
                <label class="form-check-label">12 Kolom</label>
            </div>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q2" value="0">
                <label class="form-check-label">10 Kolom</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="q2" value="0">
                <label class="form-check-label">8 Kolom</label>
            </div>
        </div>

        <div class="mb-4">
            <p class="fw-bold mb-2">3. Directive Blade di Laravel yang digunakan untuk menampilkan isi konten dari halaman turunan adalah...</p>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q3" value="0" required>
                <label class="form-check-label"><code>@@include('content')</code></label>
            </div>
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q3" value="1">
                <label class="form-check-label"><code>@@yield('content')</code></label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="q3" value="0">
                <label class="form-check-label"><code>@@stack('content')</code></label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check2-circle me-1"></i> Kirim Jawaban & Lihat Nilai
        </button>
    </form>

    <div id="hasilKuis" class="alert alert-success border-0 rounded-4 mt-4 d-none">
        <h5 class="fw-bold mb-1" id="teksNilai"></h5>
        <p class="mb-0 small" id="teksXp"></p>
    </div>
</div>

<!-- Modal Kumpul Tugas -->
<div class="modal fade" id="modalKumpulTugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-modern p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Kumpulkan Tugas Praktikum</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKumpulTugas" onsubmit="kirimTugas(event)">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Link Repository / Google Drive</label>
                        <input type="text" id="linkTugas" class="form-control rounded-3" placeholder="https://github.com/..." required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Catatan untuk Dosen</label>
                        <textarea id="catatanTugas" class="form-control rounded-3" rows="2" placeholder="Opsional..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100">Kirim Tugas Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentXp = 1250;
    let kuisSudahDinilai = false;
    let modalTugasInstance = null;

    document.addEventListener("DOMContentLoaded", function() {
        const modalEl = document.getElementById('modalKumpulTugas');
        if (modalEl && modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }
        if (modalEl && typeof bootstrap !== 'undefined') {
            modalTugasInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }
    });

    function bukaModalTugas() {
        const modalEl = document.getElementById('modalKumpulTugas');
        if (!modalTugasInstance && modalEl && typeof bootstrap !== 'undefined') {
            modalTugasInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }
        if (modalTugasInstance) {
            modalTugasInstance.show();
        }
    }

    function mulaiKuis() {
        document.getElementById('areaKuis').classList.remove('d-none');
        document.getElementById('areaKuis').scrollIntoView({ behavior: 'smooth' });
    }

    function tutupKuis() {
        document.getElementById('areaKuis').classList.add('d-none');
    }

    function hitungSkor(e) {
        e.preventDefault();
        const form = new FormData(e.target);
        let benar = 0;
        for (let val of form.values()) {
            benar += parseInt(val);
        }

        const nilai = Math.round((benar / 3) * 100);
        const tambahanXp = benar * 50;

        if (!kuisSudahDinilai) {
            currentXp += tambahanXp;
            kuisSudahDinilai = true;
            document.getElementById('xpDisplay').innerText = currentXp.toLocaleString('en-US');
        }

        document.getElementById('teksNilai').innerText = `Nilai Kamu: ${nilai} / 100 (Benar ${benar} dari 3 soal) 🎉`;
        document.getElementById('teksXp').innerText = `Kamu memperoleh +${tambahanXp} XP atas jawaban benar pada kuis ini.`;
        document.getElementById('hasilKuis').classList.remove('d-none');
    }

    function kirimTugas(e) {
        e.preventDefault();
        currentXp += 200;
        document.getElementById('xpDisplay').innerText = currentXp.toLocaleString('en-US');
        alert('Tugas berhasil dikumpulkan! +200 XP');
        e.target.reset();
        if (modalTugasInstance) {
            modalTugasInstance.hide();
        }
    }
</script>
@endpush