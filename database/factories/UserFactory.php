<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => fake()->unique()->numerify('2024######'),
            'alamat' => fake()->address(),
            'is_active' => true,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
            'nim' => null,
            'alamat' => null,
        ]);
    }

    public function petugas(): static
    {
        return $this->state(fn () => [
            'role' => 'petugas',
            'nim' => null,
            'alamat' => fake()->address(),
        ]);
    }

    public function mahasiswa(): static
    {
        return $this->state(fn () => [
            'role' => 'mahasiswa',
            'nim' => fake()->unique()->numerify('2024######'),
            'alamat' => fake()->address(),
        ]);
    }
}
