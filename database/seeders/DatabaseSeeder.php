<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\Riwayat;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (default login: admin@kampus.ac.id / password)
        $admin = User::factory()->admin()->create([
            'nama' => 'Admin SIPERKAS',
            'email' => 'admin@kampus.ac.id',
        ]);

        // 2. Akun Petugas & Mahasiswa
        $petugasList = User::factory()->petugas()->count(3)->create();
        $mahasiswaList = User::factory()->mahasiswa()->count(5)->create();

        // 3. Kategori
        $namaKategori = ['Listrik', 'Air', 'Bangunan', 'Furnitur', 'AC'];
        foreach ($namaKategori as $nama) {
            Kategori::factory()->create(['nama' => $nama]);
        }

        // 4. Lokasi
        Lokasi::factory()->count(8)->create();

        // 5. Laporan & Riwayat yang sinkron dengan alurnya
        Laporan::factory()->count(15)->create()->each(function (Laporan $laporan) use ($admin, $petugasList, $mahasiswaList) {
            $pelapor = $mahasiswaList->firstWhere('id', $laporan->id_users) ?? $mahasiswaList->random();

            // Riwayat awal: Laporan dibuat
            Riwayat::factory()->create([
                'id_laporan' => $laporan->id,
                'status' => 'verifikasi',
                'catatan' => 'Laporan dibuat',
                'id_users' => $pelapor->id,
            ]);

            if ($laporan->status === 'ditolak') {
                Riwayat::factory()->create([
                    'id_laporan' => $laporan->id,
                    'status' => 'ditolak',
                    'catatan' => 'Ditolak: foto tidak jelas sehingga kerusakan tidak bisa diverifikasi.',
                    'id_users' => $admin->id,
                ]);
            }

            if (in_array($laporan->status, ['diterima', 'progress', 'selesai'])) {
                Riwayat::factory()->create([
                    'id_laporan' => $laporan->id,
                    'status' => 'diterima',
                    'catatan' => 'Laporan diterima',
                    'id_users' => $admin->id,
                ]);
            }

            if (in_array($laporan->status, ['progress', 'selesai'])) {
                $petugas = $petugasList->firstWhere('id', $laporan->id_petugas) ?? $petugasList->random();

                Riwayat::factory()->create([
                    'id_laporan' => $laporan->id,
                    'status' => 'diterima',
                    'catatan' => 'Ditugaskan ke ' . $petugas->nama,
                    'id_users' => $admin->id,
                ]);

                Riwayat::factory()->create([
                    'id_laporan' => $laporan->id,
                    'status' => 'progress',
                    'catatan' => 'Sedang diperiksa dan dikerjakan.',
                    'id_users' => $petugas->id,
                ]);

                if ($laporan->status === 'selesai') {
                    Riwayat::factory()->create([
                        'id_laporan' => $laporan->id,
                        'status' => 'selesai',
                        'catatan' => 'Perbaikan telah selesai.',
                        'foto_bukti' => 'bukti/selesai-' . $laporan->id . '.jpg',
                        'id_users' => $petugas->id,
                    ]);
                }
            }
        });
    }
}
