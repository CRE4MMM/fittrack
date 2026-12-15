<?php

namespace Database\Factories;

use App\Models\LogLatihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LogLatihan>
 */
class LogLatihanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $latihan = \App\Models\Latihan::inRandomOrder()->firstOrFail();
        $durasi = fake()->numberBetween(10, 60);

        return [
            'user_id' => \App\Models\User::factory(),
            'latihan_id' => $latihan->id,
            'tanggal' => fake()->dateTimeBetween('-30 days'),
            'durasi' => $durasi,
            'kalori_terbakar' => (int) round($durasi * $latihan->kalori_per_menit),
        ];
    }
}
