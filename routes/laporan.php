<?php

use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::prefix('laporan')->name('laporan.')->controller(LaporanController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{laporan}', 'show')->name('show');
    Route::get('/{laporan}/edit', 'edit')->name('edit');
    Route::put('/{laporan}', 'update')->name('update');
    Route::delete('/{laporan}', 'destroy')->name('destroy');
});
