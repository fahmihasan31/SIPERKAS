<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LokasiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'gedung' => 'Gedung ' . fake()->randomElement(['A', 'B', 'C', 'D', 'Perpustakaan']),
            'lantai' => (string) fake()->numberBetween(1, 4),
            'ruangan' => 'Ruang ' . fake()->unique()->numberBetween(101, 499),
        ];
    }
}
