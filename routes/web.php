<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/users.php';
require __DIR__ . '/kategori.php';
require __DIR__ . '/lokasi.php';
require __DIR__ . '/laporan.php';

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Data Contoh Bagian Mahasiswa SIPERKAS (Sesuai Prototipe UI & PDF Bagian 4)
|--------------------------------------------------------------------------
| Nanti bisa diganti dengan Controller + Model + Database.
*/
$currentUser = [
    'id' => 4,
    'nama' => 'Budi Prasetyo',
    'email' => 'budi@student.kampus.ac.id',
    'role' => 'mahasiswa',
    'nim' => '2021101001',
    'alamat' => 'Jl. Mulyorejo No. 45',
    'is_active' => true,
    'created_at' => '2026-11-10 10:30',
];

$kategoris = [
    ['id' => 1, 'nama' => 'Listrik'],
    ['id' => 2, 'nama' => 'Air'],
    ['id' => 3, 'nama' => 'Bangunan'],
    ['id' => 4, 'nama' => 'Furnitur'],
    ['id' => 5, 'nama' => 'AC'],
];

$lokasis = [
    ['id' => 1, 'gedung' => 'Gedung A', 'lantai' => '2', 'ruangan' => 'Ruang 203'],
    ['id' => 2, 'gedung' => 'Gedung A', 'lantai' => '1', 'ruangan' => 'Koridor Utara'],
    ['id' => 3, 'gedung' => 'Gedung B', 'lantai' => '1', 'ruangan' => 'Toilet Pria'],
    ['id' => 4, 'gedung' => 'Gedung C', 'lantai' => '3', 'ruangan' => 'Laboratorium Komputer'],
    ['id' => 5, 'gedung' => 'Perpustakaan', 'lantai' => '2', 'ruangan' => 'Ruang Baca'],
];

$mhsReports = [
    [
        'id' => 1,
        'judul' => 'AC ruang kuliah tidak dingin',
        'foto' => 'laporan/ac-203.jpg',
        'foto_url' => 'images/laporan/ac-203.jpg',
        'deskripsi' => 'AC menyala tetapi tidak dingin sejak minggu lalu.',
        'status' => 'progress',
        'id_users' => 4,
        'pelapor' => 'Budi Prasetyo',
        'pelapor_nim' => '2021101001',
        'id_kategori' => 5,
        'kategori' => 'AC',
        'id_lokasi' => 1,
        'lokasi' => 'Gedung A • Lt. 2 • Ruang 203',
        'id_petugas' => 2,
        'petugas' => 'Hendra Wijaya',
        'created_at' => '2026-12-08 07:45',
        'riwayat' => [
            ['status' => 'verifikasi', 'catatan' => 'Laporan dibuat', 'foto_bukti' => null, 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'created_at' => '2026-12-08 07:45'],
            ['status' => 'diterima', 'catatan' => 'Laporan diterima', 'foto_bukti' => null, 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'created_at' => '2026-12-08 08:45'],
            ['status' => 'diterima', 'catatan' => 'Ditugaskan ke Hendra Wijaya', 'foto_bukti' => null, 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'created_at' => '2026-12-08 09:00'],
            ['status' => 'progress', 'catatan' => 'Freon habis, akan diisi ulang.', 'foto_bukti' => 'bukti/ac-203-cek.jpg', 'oleh' => 'Hendra Wijaya', 'role' => 'petugas', 'created_at' => '2026-12-09 10:30'],
        ],
    ],
    [
        'id' => 2,
        'judul' => 'Lampu koridor mati',
        'foto' => 'laporan/lampukoridor.jpg',
        'foto_url' => 'images/laporan/lampukoridor.jpg',
        'deskripsi' => 'Dua lampu di koridor utara mati.',
        'status' => 'selesai',
        'id_users' => 4,
        'pelapor' => 'Budi Prasetyo',
        'pelapor_nim' => '2021101001',
        'id_kategori' => 1,
        'kategori' => 'Listrik',
        'id_lokasi' => 2,
        'lokasi' => 'Gedung A • Lt. 1 • Koridor Utara',
        'id_petugas' => 3,
        'petugas' => 'Agus Santoso',
        'created_at' => '2026-12-05 15:10',
        'riwayat' => [
            ['status' => 'verifikasi', 'catatan' => 'Laporan dibuat', 'foto_bukti' => null, 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'created_at' => '2026-12-05 15:10'],
            ['status' => 'diterima', 'catatan' => 'Laporan diterima', 'foto_bukti' => null, 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'created_at' => '2026-12-05 15:30'],
            ['status' => 'diterima', 'catatan' => 'Ditugaskan ke Agus Santoso', 'foto_bukti' => null, 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'created_at' => '2026-12-05 15:35'],
            ['status' => 'progress', 'catatan' => 'Mulai mengganti lampu.', 'foto_bukti' => null, 'oleh' => 'Agus Santoso', 'role' => 'petugas', 'created_at' => '2026-12-06 13:00'],
            ['status' => 'selesai', 'catatan' => 'Dua lampu LED sudah diganti.', 'foto_bukti' => 'bukti/lampu-selesai.jpg', 'oleh' => 'Agus Santoso', 'role' => 'petugas', 'created_at' => '2026-12-06 14:00'],
        ],
    ],
    [
        'id' => 3,
        'judul' => 'Keran wastafel bocor',
        'foto' => 'laporan/keranbocor.jpg',
        'foto_url' => null,
        'deskripsi' => 'Air terus menetes dan lantai basah.',
        'status' => 'verifikasi',
        'id_users' => 4,
        'pelapor' => 'Budi Prasetyo',
        'pelapor_nim' => '2021101001',
        'id_kategori' => 2,
        'kategori' => 'Air',
        'id_lokasi' => 3,
        'lokasi' => 'Gedung B • Lt. 1 • Toilet Pria',
        'id_petugas' => null,
        'petugas' => null,
        'created_at' => '2026-12-13 09:20',
        'riwayat' => [
            ['status' => 'verifikasi', 'catatan' => 'Laporan dibuat', 'foto_bukti' => null, 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'created_at' => '2026-12-13 09:20'],
        ],
    ],
    [
        'id' => 5,
        'judul' => 'Kursi baca patah',
        'foto' => 'laporan/kursipatah.jpg',
        'foto_url' => null,
        'deskripsi' => 'Sandaran dua kursi patah.',
        'status' => 'ditolak',
        'id_users' => 4,
        'pelapor' => 'Budi Prasetyo',
        'pelapor_nim' => '2021101001',
        'id_kategori' => 4,
        'kategori' => 'Furnitur',
        'id_lokasi' => 5,
        'lokasi' => 'Perpustakaan • Lt. 2 • Ruang Baca',
        'id_petugas' => null,
        'petugas' => null,
        'created_at' => '2026-12-14 06:10',
        'riwayat' => [
            ['status' => 'verifikasi', 'catatan' => 'Laporan dibuat', 'foto_bukti' => null, 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'created_at' => '2026-12-14 06:10'],
            ['status' => 'ditolak', 'catatan' => 'Ditolak: foto tidak jelas sehingga kerusakan tidak bisa diverifikasi.', 'foto_bukti' => null, 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'created_at' => '2026-12-14 08:00'],
        ],
    ],
    [
        'id' => 6,
        'judul' => 'Stopkontak rusak',
        'foto' => 'laporan/stopkontak.jpg',
        'foto_url' => null,
        'deskripsi' => 'Stopkontak di dekat papan tulis longgar.',
        'status' => 'diterima',
        'id_users' => 4,
        'pelapor' => 'Budi Prasetyo',
        'pelapor_nim' => '2021101001',
        'id_kategori' => 1,
        'kategori' => 'Listrik',
        'id_lokasi' => 1,
        'lokasi' => 'Gedung A • Lt. 2 • Ruang 203',
        'id_petugas' => null,
        'petugas' => null,
        'created_at' => '2026-12-15 08:30',
        'riwayat' => [
            ['status' => 'verifikasi', 'catatan' => 'Laporan dibuat', 'foto_bukti' => null, 'oleh' => 'Budi Prasetyo', 'role' => 'mahasiswa', 'created_at' => '2026-12-15 08:30'],
            ['status' => 'diterima', 'catatan' => 'Laporan diterima', 'foto_bukti' => null, 'oleh' => 'Admin SIPERKAS', 'role' => 'admin', 'created_at' => '2026-12-15 09:00'],
        ],
    ],
];

// =========================================================================
// 1. BERANDA & AUTENTIKASI MAHASISWA
// =========================================================================
Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/register', fn () => view('auth.register'))->name('register');

// =========================================================================
// 2. PORTAL MAHASISWA
// =========================================================================
Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () use ($currentUser, $kategoris, $lokasis, $mhsReports) {
    $shared = [
        'role' => 'mahasiswa',
        'currentUser' => $currentUser,
        'sidebarBadges' => ['laporan' => count($mhsReports)],
    ];

    Route::get('/dashboard', fn () => view('mahasiswa.dashboard', array_merge($shared, [
        'reports' => $mhsReports,
    ])))->name('dashboard');

    Route::get('/laporan', fn () => view('mahasiswa.laporan.index', array_merge($shared, [
        'reports' => $mhsReports,
    ])))->name('laporan.index');

    Route::get('/laporan/create', fn () => view('mahasiswa.laporan.create', array_merge($shared, [
        'kategoris' => $kategoris,
        'lokasis' => $lokasis,
    ])))->name('laporan.create');

    Route::get('/laporan/{id}', function ($id) use ($mhsReports, $shared) {
        $report = collect($mhsReports)->firstWhere('id', (int) $id) ?? $mhsReports[0];

        return view('mahasiswa.laporan.show', array_merge($shared, ['report' => $report]));
    })->name('laporan.show');

    Route::get('/laporan/{id}/edit', function ($id) use ($mhsReports, $kategoris, $lokasis, $shared) {
        $report = collect($mhsReports)->firstWhere('id', (int) $id) ?? $mhsReports[2];
        if ($report['status'] !== 'verifikasi') {
            return redirect()->route('mahasiswa.laporan.show', $report['id']);
        }

        return view('mahasiswa.laporan.edit', array_merge($shared, [
            'report' => $report,
            'kategoris' => $kategoris,
            'lokasis' => $lokasis,
        ]));
    })->name('laporan.edit');

    Route::get('/profil', fn () => view('mahasiswa.profil', $shared))->name('profil');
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

Route::prefix('petugas')->name('petugas.')->group(function () {
    $currentUser = [
        'nama' => 'Petugas SIPERKAS',
        'email' => 'petugas@siperkas.local',
        'alamat' => 'Jl. Ketintang No. 156, Surabaya',
        'telepon' => '081234567890',
        'role' => 'petugas',
    ];

    $sidebarBadges = ['tugas' => 2];

    $tasks = [
    [
        'id' => 1,
        'kode' => 'LPR-001',
        'judul' => 'AC Ruang 203 Tidak Dingin',
        'lokasi' => 'Gedung A - Lt. 2 - R.203',
        'kategori' => 'HVAC',
        'status' => 'Progress',
        'prioritas' => 'Tinggi',
        'created_at' => '02 Jan 2027 08:30',
        'pelapor' => 'Budi Santoso',
        'pelapor_nim' => '108052500001',
        'petugas' => 'Petugas SIPERKAS',
        'deskripsi' => 'Unit AC tidak mengeluarkan udara dingin sejak pagi.',
        'foto' => 'images/laporan/ac-203.jpg',
    ],
    [
        'id' => 2,
        'kode' => 'LPR-002',
        'judul' => 'Lampu Koridor Mati',
        'lokasi' => 'Gedung B - Lt. 1 - Koridor',
        'kategori' => 'Kelistrikan',
        'status' => 'Ditugaskan',
        'prioritas' => 'Sedang',
        'created_at' => '02 Jan 2027 09:10',
        'pelapor' => 'Siti Aminah',
        'pelapor_nim' => '108052500002',
        'petugas' => 'Petugas SIPERKAS',
        'deskripsi' => 'Dua lampu TL di koridor utama padam.',
        'foto' => 'images/laporan/lampukoridor.jpg',
    ],
];

    Route::get('/dashboard', function () use ($currentUser, $sidebarBadges, $tasks) {
        return view('petugas.dashboard', [
            'role' => 'petugas',
            'currentUser' => $currentUser,
            'sidebarBadges' => $sidebarBadges,
            'tasks' => $tasks,
        ]);
    })->name('dashboard');

    Route::get('/tugas', function () use ($currentUser, $sidebarBadges, $tasks) {
        return view('petugas.tugas.index', [
            'role' => 'petugas',
            'currentUser' => $currentUser,
            'sidebarBadges' => $sidebarBadges,
            'tasks' => $tasks,
        ]);
    })->name('tugas.index');

    Route::get('/tugas/{id}', function ($id) use ($currentUser, $sidebarBadges, $tasks) {
    $report = collect($tasks)->firstWhere('id', (int) $id) ?? $tasks[0];
    $report['riwayat'] = [
    [
        'status' => 'diterima',
        'created_at' => '02 Jan 2027 08:30',
        'catatan' => 'Tugas diterima petugas',
        'oleh' => 'Admin SIPERKAS',
        'role' => 'admin',
        'foto_bukti' => null,
    ],
    [
        'status' => 'progress',
        'created_at' => '02 Jan 2027 09:15',
        'catatan' => 'Pengecekan awal di lokasi',
        'oleh' => 'Petugas SIPERKAS',
        'role' => 'petugas',
        'foto_bukti' => 'images/laporan/ac-203.jpg',
    ],
];

    return view('petugas.tugas.show', [
        'role' => 'petugas',
        'currentUser' => $currentUser,
        'sidebarBadges' => $sidebarBadges,
        'report' => $report,
    ]);
})->name('tugas.show');

    Route::post('/tugas/{id}/progres', function ($id) {
        return back()->with('status', "Progres tugas #{$id} diperbarui.");
    })->name('tugas.update');

    Route::get('/profil', function () use ($currentUser, $sidebarBadges) {
        $viewName = view()->exists('petugas.profil') ? 'petugas.profil' : 'petugas.profile';

        return view($viewName, [
            'role' => 'petugas',
            'currentUser' => $currentUser,
            'sidebarBadges' => $sidebarBadges,
        ]);
    })->name('profil');
});
