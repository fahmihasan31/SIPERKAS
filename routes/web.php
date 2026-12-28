<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/users.php';
require __DIR__ . '/kategori.php';
require __DIR__ . '/lokasi.php';
require __DIR__ . '/laporan.php';

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

