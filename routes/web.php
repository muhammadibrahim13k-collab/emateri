<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected Routes (Wajib Login / Middleware Auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [MateriController::class, 'dashboard'])->name('dashboard');
    
    // Modul CRUD 1: Mata Pelajaran
    Route::resource('mapel', MataPelajaranController::class)->except(['create', 'show', 'edit']);
    
    // Modul CRUD 2: Materi Pembelajaran + PDF
    Route::get('/materi/cetak-pdf', [MateriController::class, 'cetakPdf'])->name('materi.pdf');
    Route::resource('materi', MateriController::class);

    // Fitur Interaktif Siswa: Tugas & Kuis, Sertifikat, Jadwal Belajar
    Route::view('/tugas-kuis', 'fitur.kuis')->name('kuis.index');
    Route::view('/sertifikat', 'fitur.sertifikat')->name('sertifikat.index');
    Route::view('/jadwal-belajar', 'fitur.jadwal')->name('jadwal.index');
});