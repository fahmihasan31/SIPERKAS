<?php

use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::prefix('kategori')->name('kategori.')->controller(KategoriController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{kategori}/edit', 'edit')->name('edit');
    Route::put('/{kategori}', 'update')->name('update');
    Route::delete('/{kategori}', 'destroy')->name('destroy');
});
