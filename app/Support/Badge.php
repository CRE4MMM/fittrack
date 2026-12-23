<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Carbon;

class Badge
{
    public static function untuk(User $user): array
    {
        $log = $user->logLatihan()->get(['tanggal', 'kalori_terbakar', 'jarak']);

        $total = $log->count();
        $kalori = (int) $log->sum('kalori_terbakar');
        $jarak = round((float) $log->sum('jarak'), 1);
        $streak = self::streakTerpanjang(
            $log->map(fn ($l) => $l->tanggal->toDateString())->unique()->sort()->values()->all()
        );

        // [nama, syarat, ikon, nilai pengguna, target]
        $aturan = [
            ['Langkah pertama', 'Catat 1 latihan', 'bi-flag', $total, 1],
            ['Rajin', 'Catat 10 latihan', 'bi-journal-check', $total, 10],
            ['Konsisten', 'Catat 50 latihan', 'bi-award', $total, 50],
            ['Streak 3 hari', '3 hari berturut-turut', 'bi-fire', $streak, 3],
            ['Streak 7 hari', '7 hari berturut-turut', 'bi-fire', $streak, 7],
            ['Streak 30 hari', '30 hari berturut-turut', 'bi-fire', $streak, 30],
            ['Pembakar kalori', 'Bakar 1.000 kkal', 'bi-lightning-charge', $kalori, 1000],
            ['Jarak 42 km', 'Total jarak 42 km', 'bi-geo-alt', $jarak, 42],
        ];

        return array_map(fn ($b) => [
            'nama' => $b[0],
            'syarat' => $b[1],
            'ikon' => $b[2],
            'nilai' => $b[3],
            'target' => $b[4],
            'diraih' => $b[3] >= $b[4],
            'persen' => (int) min(100, floor($b[3] / $b[4] * 100)),
        ], $aturan);
    }

    // Hari berturut-turut terpanjang dari daftar tanggal unik (Y-m-d, urut naik)
    private static function streakTerpanjang(array $tanggal): int
    {
        $terpanjang = 0;
        $hitung = 0;
        $sebelumnya = null;

        foreach ($tanggal as $t) {
            $hitung = $sebelumnya && Carbon::parse($sebelumnya)->addDay()->toDateString() === $t
                ? $hitung + 1
                : 1;

            $terpanjang = max($terpanjang, $hitung);
            $sebelumnya = $t;
        }

        return $terpanjang;
    }
}