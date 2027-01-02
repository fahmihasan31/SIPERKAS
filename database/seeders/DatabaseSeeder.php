<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'adminsiperkas@gmail.com'],
            [
                'nama' => 'Admin SIPERKAS',
                'password' => Hash::make('adminsiperkas'),
                'role' => 'admin',
                'nim' => null,
                'alamat' => null,
                'is_active' => true,
            ]
        );

        $lokasiList = [
            // Gedung Utama
            ['gedung' => 'Gedung Utama', 'lantai' => 'Lt G'],
            ['gedung' => 'Gedung Utama', 'lantai' => 'Lt 1'],
            ['gedung' => 'Gedung Utama', 'lantai' => 'Lt 2'],
            ['gedung' => 'Gedung Utama', 'lantai' => 'Lt 3'],
            ['gedung' => 'Gedung Utama', 'lantai' => 'Rooftop'],

            // Gedung SBS
            ['gedung' => 'Gedung SBS', 'lantai' => 'Lt 1'],
            ['gedung' => 'Gedung SBS', 'lantai' => 'Lt 2'],
            ['gedung' => 'Gedung SBS', 'lantai' => 'Lt 3'],
            ['gedung' => 'Gedung SBS', 'lantai' => 'Lt 4'],
            ['gedung' => 'Gedung SBS', 'lantai' => 'Lt 5'],

            // Lokasi tanpa lantai
            ['gedung' => 'Gedung Admisi', 'lantai' => '-'],
            ['gedung' => 'Masjid', 'lantai' => '-'],
            ['gedung' => 'Lapangan Hybrid', 'lantai' => '-'],
            ['gedung' => 'Parkiran Mobil', 'lantai' => '-'],
            ['gedung' => 'Parkiran Motor', 'lantai' => '-'],
            ['gedung' => 'Stadium Badminton', 'lantai' => '-'],
            ['gedung' => 'Asrama', 'lantai' => '-'],
            ['gedung' => 'Gazebo', 'lantai' => '-'],
        ];

        foreach ($lokasiList as $item) {
            Lokasi::firstOrCreate($item);
        }
    }
}
