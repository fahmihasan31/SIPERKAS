<?php

use App\Http\Controllers\LokasiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('lokasi')
    ->name('lokasi.')
    ->controller(LokasiController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{lokasi}/edit', 'edit')->name('edit');
        Route::put('/{lokasi}', 'update')->name('update');
        Route::delete('/{lokasi}', 'destroy')->name('destroy');
    });
