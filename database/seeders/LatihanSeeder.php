<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LatihanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Kardio' => ['Jalan kaki' => 4, 'Lari' => 10, 'Treadmill' => 8, 'Bersepeda' => 7],
            'Kekuatan' => ['Push up' => 7, 'Sit up' => 6, 'Squat' => 6, 'Angkat beban' => 5],
            'Senam & Fleksibilitas' => ['Senam aerobik' => 6, 'Yoga' => 3, 'Peregangan' => 2],
        ];

        foreach ($data as $namaKategori => $daftar) {
            $kategori = \App\Models\KategoriLatihan::firstOrCreate(['nama' => $namaKategori]);

            foreach ($daftar as $nama => $kalori) {
                $kategori->latihan()->firstOrCreate(['nama_latihan' => $nama], ['kalori_per_menit' => $kalori]);
            }
        }
    }
}
