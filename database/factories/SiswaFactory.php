<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nis' => (string) fake()->unique()->numberBetween(1000000000, 9999999999),
            'nama' => fake()->name(),
            'no_hp_orang_tua' => '08'.fake()->numerify('##########'),
        ];
    }
}
