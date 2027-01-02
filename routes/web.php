<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

require __DIR__ . '/auth.php';
require __DIR__ . '/users.php';
require __DIR__ . '/lokasi.php';
require __DIR__ . '/laporan.php';

// Beranda publik
Route::get('/', fn () => view('welcome'))->name('home');

// Menyajikan foto upload dari disk public tanpa bergantung symlink public/storage
Route::get('/media/{path}', function (string $path) {
    $clean = ltrim($path, '/');
    abort_if(str_contains($clean, '..') || !preg_match('#^(laporan|bukti)/#', $clean), 404);
    abort_unless(Storage::disk('public')->exists($clean), 404);

    return Storage::disk('public')->response($clean);
})->where('path', '.*')->middleware('auth')->name('media.show');

// Portal Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->controller(MahasiswaController::class)
    ->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/laporan', 'laporanIndex')->name('laporan.index');
        Route::get('/laporan/create', 'laporanCreate')->name('laporan.create');
        Route::get('/laporan/{laporan}', 'laporanShow')->name('laporan.show');
        Route::get('/laporan/{laporan}/edit', 'laporanEdit')->name('laporan.edit');
        Route::get('/profil', 'profil')->name('profil');
        Route::put('/profil', 'updateProfil')->name('profil.update');
    });

// Portal Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/laporan', 'laporanIndex')->name('laporan.index');
        Route::get('/laporan/{laporan}', 'laporanShow')->name('laporan.show');
        Route::get('/master', 'masterIndex')->name('master.index');
        Route::get('/profil', 'profil')->name('profil');
        Route::put('/profil', 'updateProfil')->name('profil.update');
    });

// Portal Petugas
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->controller(PetugasController::class)
    ->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/tugas', 'tugasIndex')->name('tugas.index');
        Route::get('/tugas/{laporan}', 'tugasShow')->name('tugas.show');
        Route::get('/profil', 'profil')->name('profil');
        Route::put('/profil', 'updateProfil')->name('profil.update');
    });
