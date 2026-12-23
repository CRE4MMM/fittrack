<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(LatihanSeeder::class);

        $user = \App\Models\User::factory()->create(['nama' => 'Pengguna Demo', 'email' => 'demo@fittrack.test']);
        // \App\Models\LogLatihan::factory(20)->for($user)->create();
        // \App\Models\PengukuranTubuh::factory(8)->for($user)->create();
    }
}
