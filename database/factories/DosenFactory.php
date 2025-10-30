<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DosenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'nip' => $this->faker->unique()->numerify('19#########'),
            'bidang_keahlian' => $this->faker->randomElement(['AI', 'Database', 'Web Programming', 'Jaringan']),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
