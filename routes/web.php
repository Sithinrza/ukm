<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UkmController;
use App\Http\Controllers\AnggotaUkmController;



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
// ... (use controller lainnya yang sudah ada)

// Route Guest (Hanya bisa diakses jika belum login)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login'])->name('login.process');
});

// Route Auth (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

     Route::resource('mahasiswa', MahasiswaController::class);
    Route::get('mahasiswa-pdf', [MahasiswaController::class, 'cetakPdf'])->name('mahasiswa.pdf');
    Route::get('mahasiswa-excel', [MahasiswaController::class, 'cetakExcel'])->name('mahasiswa.excel');

    // Menu UKM
    Route::resource('ukm', UkmController::class);
    Route::get('ukm-pdf', [UkmController::class, 'cetakPdf'])->name('ukm.pdf');
    Route::get('ukm-excel', [UkmController::class, 'cetakExcel'])->name('ukm.excel');

    // Menu Pendaftaran & Anggota (Bisa digabung di 1 Controller)
    Route::resource('anggota', AnggotaUkmController::class);
    Route::get('anggota-pdf', [AnggotaUkmController::class, 'cetakPdf'])->name('anggota.pdf');
    Route::get('anggota-excel', [AnggotaUkmController::class, 'cetakExcel'])->name('anggota.excel');
});
