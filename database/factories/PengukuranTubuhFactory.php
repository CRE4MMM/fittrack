<?php

namespace Database\Factories;

use App\Models\PengukuranTubuh;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengukuranTubuh>
 */
class PengukuranTubuhFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'tanggal' => fake()->dateTimeBetween('-90 days'),
            'berat' => fake()->randomFloat(1, 60, 70),
            'lingkar_pinggang' => fake()->randomFloat(1, 70, 85),
        ];
    }
}
