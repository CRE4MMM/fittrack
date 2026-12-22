<?php

namespace App\Support;

use App\Models\Latihan;
use App\Models\User;

class Kalori
{
    public const BERAT_ASUMSI = 60;

    // MET umum (kode Compendium 2024 di komentar)
    private const MET = [
        'jalan kaki' => 3.8,    // 17190
        'lari' => 9.3,          // 12050
        'treadmill' => 4.8,     // 17358
        'bersepeda' => 7.0,     // 01014
        'push up' => 3.8,       // 02022
        'sit up' => 3.8,        // 02022
        'squat' => 5.0,         // 02052
        'angkat beban' => 3.5,  // 02054
        'senam aerobik' => 7.3, // 02000
        'yoga' => 2.3,          // 02175
        'peregangan' => 2.3,    // 02101
    ];

    // [batas atas km/jam, MET]
    private const LARI = [[6.4, 3.3], [6.9, 6.5], [8.0, 7.8], [8.9, 8.5], [9.6, 9.0], [10.5, 9.3], [11.0, 10.5], [11.8, 11.0], [12.6, 11.8], [13.5, 12.0], [14.2, 12.5], [14.9, 13.0], [17.0, 14.8], [999999, 16.8]];
    private const JALAN = [[3.2, 2.3], [4.0, 2.8], [4.5, 3.0], [5.6, 3.8], [6.4, 4.8], [7.2, 5.5], [8.0, 7.0], [999999, 8.5]];
    private const TREADMILL = [[1.9, 2.1], [3.2, 2.8], [4.0, 3.0], [4.8, 3.5], [5.6, 3.8], [6.4, 4.8], [7.2, 5.8], [8.0, 6.8], [9.0, 8.3]];
    private const SEPEDA = [[16.0, 4.0], [19.3, 6.8], [22.5, 8.0], [25.7, 10.0], [30.6, 12.0], [999999, 16.8]];

    public static function met(Latihan $latihan, int $durasi, ?float $jarak = null): float
    {
        $nama = strtolower($latihan->nama_latihan);
        $tabel = [
            'jalan kaki' => self::JALAN,
            'lari' => self::LARI,
            'treadmill' => array_merge(self::TREADMILL, self::LARI),
            'bersepeda' => self::SEPEDA,
        ][$nama] ?? null;

        if ($tabel && $jarak > 0 && $durasi > 0) {
            $kecepatan = $jarak / ($durasi / 60);

            foreach ($tabel as [$batas, $met]) {
                if ($kecepatan < $batas) {
                    return $met;
                }
            }
        }

        // Latihan di luar daftar: kalori_per_menit lama setara MET pada berat 60 kg
        return self::MET[$nama] ?? (float) $latihan->kalori_per_menit;
    }

    public static function berat(User $user, ?string $tanggal = null): array
    {
        $data = $user->pengukuranTubuh()
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal', '<=', $tanggal))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->first();

        return $data ? [(float) $data->berat, false] : [self::BERAT_ASUMSI, true];
    }

    public static function hitung(User $user, Latihan $latihan, int $durasi, ?float $jarak, string $tanggal): int
    {
        [$berat] = self::berat($user, $tanggal);

        return (int) round(self::met($latihan, $durasi, $jarak) * $berat * $durasi / 60);
    }
}