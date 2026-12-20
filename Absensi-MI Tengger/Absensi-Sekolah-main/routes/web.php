<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\ImportSiswaController;
use App\Http\Controllers\KelasController;
use Illuminate\Support\Facades\Route;

// 1. GUEST (Belum Login)
Route::get('/', function () { return view('auth.login'); });
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// 2. AUTH (Sudah Login)
Route::middleware('auth')->group(function () {
    
    // Dashboard & Logout
    Route::get('/dashboard', [DashboardController::class, 'dashboardView'])->name('dashboard')->middleware('auth');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ABSENSI (Hanya pakai SATU rute utama yang ke DashboardController)
    Route::get('/absensi/{id}', [AbsensiController::class, 'show'])->name('absensi.show')->middleware('auth');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/kelas/{id_kelas}/absensi/hari_ini', [AbsensiController::class, 'hariIni'])->name('absensi.hari_ini');
    Route::put('/absensi/{nis}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{nis}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::get('absensi/kelas/{id_kelas}', [AbsensiController::class, 'show'])->name('kelas.show');

    // MANAJEMEN GURU (Admin Only)
    Route::get('/admin/guru/index', [AdminController::class, 'index'])->name('admin.guru.index');
    Route::get('/admin/guru/create', [AdminController::class, 'createGuruForm'])->name('admin.guru.create');
    Route::post('/admin/guru/store', [AdminController::class, 'storeGuru'])->name('admin.guru.store');
    Route::delete('/admin/guru/destroy/{id_guru}', [AdminController::class, 'destroyGuru'])->name('admin.destroyGuru');
    Route::post('/admin/guru/reset/{id}', [AdminController::class, 'resetPassword'])->name('admin.guru.reset');

    // MANAJEMEN SISWA
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
    Route::delete('/siswa/{nis}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::delete('/kelas/{id_kelas}/delete-all-siswa', [KelasController::class, 'deleteAllSiswa'])->name('kelas.deleteAllSiswa');

    // IMPORT & REKAP
    Route::get('/siswa/download-template', [ImportSiswaController::class, 'downloadTemplate'])->name('siswa.download_template');
    Route::get('/siswa/import/{kelasId}', [ImportSiswaController::class, 'showForm'])->name('siswa.import.form');
    Route::post('/siswa/import', [ImportSiswaController::class, 'import'])->name('siswa.import.store');
    Route::get('/kelas/{classId}/rekap/download', [RekapController::class, 'downloadRekapByClass'])->name('kelas.rekap.download');

    // EDIT WALI KELAS
    Route::get('/kelas/{id_kelas}/edit-guru', [WaliKelasController::class, 'editKelas'])->name('guru.edit_kelas');
    Route::put('/kelas/{id_kelas}/update-guru', [WaliKelasController::class, 'updateKelas'])->name('guru.update_kelas');
});