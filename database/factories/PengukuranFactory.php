<?php

namespace Database\Factories;

use App\Models\Pengukuran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengukuran>
 */
class PengukuranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pengguna_id' => User::factory(),
            'waktu_ukur' => fake()->dateTimeBetween('-1 month'),
            'sistolik' => fake()->numberBetween(100, 160),
            'diastolik' => fake()->numberBetween(60, 99),
            'nadi' => fake()->numberBetween(60, 100),
        ];
    }
}
