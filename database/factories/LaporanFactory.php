<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaporanFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['verifikasi', 'diterima', 'ditolak', 'progress', 'selesai']);
        $petugas = in_array($status, ['progress', 'selesai'])
            ? User::where('role', 'petugas')->inRandomOrder()->value('id')
            : null;

        return [
            'judul' => fake()->sentence(3),
            'foto' => 'laporan/dummy-' . fake()->numberBetween(1, 5) . '.jpg',
            'deskripsi' => fake()->paragraph(2),
            'status' => $status,
            'id_users' => User::where('role', 'mahasiswa')->inRandomOrder()->value('id') ?? User::factory()->mahasiswa(),
            'id_kategori' => Kategori::inRandomOrder()->value('id') ?? Kategori::factory(),
            'id_lokasi' => Lokasi::inRandomOrder()->value('id') ?? Lokasi::factory(),
            'id_petugas' => $petugas,
        ];
    }
}
