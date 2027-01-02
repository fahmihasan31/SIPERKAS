<?php

use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,mahasiswa,petugas'])
    ->prefix('laporan')
    ->name('laporan.')
    ->controller(LaporanController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::middleware('role:admin,mahasiswa')->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{laporan}/edit', 'edit')->name('edit');
            Route::delete('/{laporan}', 'destroy')->name('destroy');
        });

        Route::get('/{laporan}', 'show')->name('show');
        Route::put('/{laporan}', 'update')->name('update');
    });
