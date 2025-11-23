<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Kader\BalitaController;
use App\Http\Controllers\Kader\LansiaController;
use App\Http\Controllers\Kader\DashboardController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari-pasien', [HomeController::class, 'search'])->name('cari.pasien');

// 2. Rute Autentikasi
Route::get('/login/kader', [AuthController::class, 'showKaderLogin'])->name('login.kader');
Route::post('/login/kader', [AuthController::class, 'kaderLogin']);

Route::get('/login/admin', [AuthController::class, 'showAdminLogin'])->name('login.admin');
Route::post('/login/admin', [AuthController::class, 'adminLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Group Route KADER (Perlu Login sebagai Kader)
Route::middleware(['auth:web'])->prefix('kader')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('kader.dashboard');

    // Balita
    Route::resource('balita', BalitaController::class);
    Route::post('/balita/{id}/periksa', [BalitaController::class, 'storePemeriksaan'])->name('balita.periksa'); // Route Baru

    // Lansia (Ganti route placeholder sebelumnya dengan ini)
    Route::resource('lansia', LansiaController::class);
    Route::post('/lansia/{id}/periksa', [LansiaController::class, 'storePemeriksaan'])->name('lansia.periksa'); // Route Baru
});

// GROUP ROUTE ADMIN
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Manajemen Kader
    Route::get('/kader', [AdminController::class, 'listKader'])->name('admin.kader.index');
    Route::post('/kader', [AdminController::class, 'storeKader'])->name('admin.kader.store');
    Route::delete('/kader/{id}', [AdminController::class, 'deleteKader'])->name('admin.kader.delete');

    // Manajemen Jadwal
    Route::get('/jadwal', [AdminController::class, 'listJadwal'])->name('admin.jadwal.index');
    Route::post('/jadwal', [AdminController::class, 'storeJadwal'])->name('admin.jadwal.store');

    Route::get('/laporan/balita/excel', [AdminController::class, 'exportBalitaExcel'])->name('admin.laporan.balita.excel');
    Route::get('/laporan/balita/pdf', [AdminController::class, 'exportBalitaPdf'])->name('admin.laporan.balita.pdf');

    Route::get('/laporan/lansia/excel', [AdminController::class, 'exportLansiaExcel'])->name('admin.laporan.lansia.excel');
    Route::get('/laporan/lansia/pdf', [AdminController::class, 'exportLansiaPdf'])->name('admin.laporan.lansia.pdf');
});
