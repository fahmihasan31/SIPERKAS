<?php

namespace Database\Factories;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RiwayatFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_laporan' => Laporan::inRandomOrder()->value('id') ?? Laporan::factory(),
            'status' => 'verifikasi',
            'catatan' => fake()->sentence(),
            'foto_bukti' => null,
            'id_users' => User::inRandomOrder()->value('id') ?? User::factory(),
        ];
    }
}
