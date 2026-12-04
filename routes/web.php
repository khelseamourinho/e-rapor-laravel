<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('home');

// Rute autentikasi untuk tamu dan user yang sudah login.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman khusus siswa: daftar rapor milik sendiri.
Route::middleware(['auth', 'role:siswa'])->group(function (): void {
    Route::get('/daftar_rapor', [RaporController::class, 'daftarRapor'])->name('daftar_rapor');
});

// Detail rapor: bisa dibuka siswa pemilik rapor dan guru.
Route::middleware(['auth', 'role:siswa,guru'])->group(function (): void {
    Route::get('/rapor/{rapor:slug}', [RaporController::class, 'show'])->name('rapor.show');
});

// Halaman khusus guru: kelola rapor siswa perwalian.
Route::middleware(['auth', 'role:guru'])->group(function (): void {
    Route::get('/kelola_rapor', [RaporController::class, 'kelolaRapor'])->name('kelola_rapor.index');
    Route::get('/kelola_rapor/tambah', [RaporController::class, 'create'])->name('kelola_rapor.create');
    Route::post('/kelola_rapor', [RaporController::class, 'store'])->name('kelola_rapor.store');
    Route::get('/kelola_rapor/{rapor}/nilai/edit', [RaporController::class, 'editNilai'])->name('kelola_rapor.edit_nilai');
    Route::put('/kelola_rapor/{rapor}/nilai', [RaporController::class, 'updateNilai'])->name('kelola_rapor.update_nilai');
    Route::post('/kelola_rapor/{rapor}/validasi', [RaporController::class, 'validasi'])->name('kelola_rapor.validasi');
    Route::delete('/kelola_rapor/{rapor}', [RaporController::class, 'destroy'])->name('kelola_rapor.destroy');
});

// Halaman khusus admin: kelola data user dan penempatan rapor.
Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/kelola_user', [UserController::class, 'index'])->name('kelola_user.index');
    Route::post('/kelola_user', [UserController::class, 'store'])->name('kelola_user.store');
    Route::put('/kelola_user/{user}', [UserController::class, 'update'])->name('kelola_user.update');
    Route::delete('/kelola_user/{user}', [UserController::class, 'destroy'])->name('kelola_user.destroy');

    Route::get('/kelola_penempatan', [RaporController::class, 'kelolaPenempatan'])->name('kelola_penempatan.index');
    Route::post('/kelola_penempatan', [RaporController::class, 'storePenempatan'])->name('kelola_penempatan.store');
    Route::put('/kelola_penempatan/{rapor}', [RaporController::class, 'updatePenempatan'])->name('kelola_penempatan.update');
});
