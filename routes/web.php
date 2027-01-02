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

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', siperkasAdminDummyData());
    })->name('dashboard');

    Route::get('/laporan', function () {
        return view('admin.laporan.index', siperkasAdminDummyData());
    })->name('laporan.index');

    Route::get('/laporan/{id}', function ($id) {
        $data = siperkasAdminDummyData();
        $data['report'] = collect($data['reports'])->firstWhere('id', (int) $id) ?? $data['reports'][0];
        return view('admin.laporan.show', $data);
    })->name('laporan.show');

       Route::get('/master', function () {
        return view('admin.master.index', siperkasAdminDummyData());
    })->name('master.index');

    Route::get('/profil', function () {
        return view('admin.profil', siperkasAdminDummyData());
    })->name('profil');
});

function siperkasAdminDummyData(): array
{
    $reports = [
        [
            'id' => 1,
            'judul' => 'AC ruang kuliah tidak dingin',
            'foto' => 'laporan/ac-203.jpg',
            'deskripsi' => 'AC menyala tetapi tidak mengeluarkan udara dingin sejak minggu lalu.',
            'status' => 'progress',
            'kategori' => 'AC',
            'lokasi' => 'Gedung A - Ruang 203',
            'pelapor' => 'Budi Prasetyo',
            'pelapor_nim' => '2021101001',
            'petugas' => 'Hendra Wijaya',
            'created_at' => '2026-12-08 07:45:00',
            'riwayat' => [
                ['status' => 'terkirim', 'catatan' => 'Laporan diterima sistem.', 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'waktu' => '2026-12-08 07:45:00', 'created_at' => '2026-12-08 07:45:00'],
                ['status' => 'progress', 'catatan' => 'Ditugaskan ke Hendra Wijaya.', 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'waktu' => '2026-12-08 09:00:00', 'created_at' => '2026-12-08 09:00:00'],
            ],
        ],
        [
            'id' => 2,
            'judul' => 'Lampu koridor mati',
            'foto' => 'laporan/lampukoridor.jpg',
            'deskripsi' => 'Dua lampu di koridor utara mati sehingga area gelap saat sore.',
            'status' => 'selesai',
            'kategori' => 'Listrik',
            'lokasi' => 'Gedung A - Koridor Utara',
            'pelapor' => 'Siti Rahmawati',
            'pelapor_nim' => '2021101002',
            'petugas' => 'Agus Santoso',
            'created_at' => '2026-12-05 15:10:00',
            'riwayat' => [
                ['status' => 'terkirim', 'catatan' => 'Laporan diterima sistem.', 'oleh' => 'Siti Rahmawati', 'role' => 'mahasiswa', 'waktu' => '2026-12-05 15:10:00', 'created_at' => '2026-12-05 15:10:00'],
                ['status' => 'progress', 'catatan' => 'Ditugaskan ke Agus Santoso.', 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'waktu' => '2026-12-05 16:00:00', 'created_at' => '2026-12-05 16:00:00'],
                ['status' => 'selesai', 'catatan' => 'Lampu sudah diganti.', 'oleh' => 'Agus Santoso', 'role' => 'petugas', 'waktu' => '2026-12-06 10:30:00', 'created_at' => '2026-12-06 10:30:00'],
            ],
        ],
        [
            'id' => 3,
            'judul' => 'Keran wastafel bocor',
            'foto' => null,
            'deskripsi' => 'Air terus menetes dari keran wastafel dan lantai menjadi basah.',
            'status' => 'terkirim',
            'kategori' => 'Air',
            'lokasi' => 'Gedung B - Toilet Pria',
            'pelapor' => 'Budi Prasetyo',
            'pelapor_nim' => '2021101001',
            'petugas' => null,
            'created_at' => '2026-12-13 09:20:00',
            'riwayat' => [
                ['status' => 'terkirim', 'catatan' => 'Laporan diterima sistem.', 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'waktu' => '2026-12-13 09:20:00', 'created_at' => '2026-12-13 09:20:00'],
            ],
        ],
    ];

    return [
        'role' => 'admin',
        'currentUser' => [
            'nama' => 'Admin SIPERKAS',
            'email' => 'admin@kampus.ac.id',
            'alamat' => 'Gedung Rektorat Lt. 2',
            'role' => 'admin',
        ],
        'sidebarBadges' => [
            'laporan' => collect($reports)->whereNull('petugas')->count(),
        ],
        'reports' => $reports,
        'kategoris' => [
            ['id' => 1, 'nama' => 'Listrik'],
            ['id' => 2, 'nama' => 'Air'],
            ['id' => 3, 'nama' => 'Bangunan'],
            ['id' => 4, 'nama' => 'Furnitur'],
            ['id' => 5, 'nama' => 'AC'],
        ],
                'lokasis' => [
            ['id' => 1, 'nama' => 'Gedung A - Ruang 203', 'gedung' => 'Gedung A', 'lantai' => 2, 'ruangan' => 'Ruang 203'],
            ['id' => 2, 'nama' => 'Gedung A - Koridor Utara', 'gedung' => 'Gedung A', 'lantai' => 1, 'ruangan' => 'Koridor Utara'],
            ['id' => 3, 'nama' => 'Gedung B - Toilet Pria', 'gedung' => 'Gedung B', 'lantai' => 1, 'ruangan' => 'Toilet Pria'],
        ],
        'users' => [],
        'petugasList' => [
            [
                'id' => 2,
                'nama' => 'Hendra Wijaya',
                'email' => 'hendra@kampus.ac.id',
                'alamat' => 'Jl. Ketintang No. 156, Surabaya',
            ],
            [
                'id' => 3,
                'nama' => 'Agus Santoso',
                'email' => 'agus@kampus.ac.id',
                'alamat' => 'Jl. Gayungan No. 12, Surabaya',
            ],
        ],
    ];
}
