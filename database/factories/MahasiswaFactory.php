<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'nim' => $this->faker->unique()->numerify('22A####'),
            'prodi' => $this->faker->randomElement(['Informatika', 'Sistem Informasi', 'Teknik Komputer']),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
