<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RingkasanController extends Controller
{
    public function __invoke(Request $request)
    {
        $log = $request->user()->logLatihan()->get();

        // Tanggal latihan unik, urut dari yang paling lama
        $tanggal = $log->map(fn ($l) => Carbon::parse($l->tanggal)->toDateString())
            ->unique()->sort()->values();

        // Streak terpanjang
        $terpanjang = 0;
        $akhirTerpanjang = null;
        $hitung = 0;
        $sebelumnya = null;

        foreach ($tanggal as $t) {
            $hitung = $sebelumnya && Carbon::parse($sebelumnya)->addDay()->toDateString() === $t
                ? $hitung + 1
                : 1;

            if ($hitung > $terpanjang) {
                $terpanjang = $hitung;
                $akhirTerpanjang = Carbon::parse($t);
            }

            $sebelumnya = $t;
        }

        // Streak saat ini: tetap hidup kalau latihan terakhir hari ini atau kemarin
        $ada = $tanggal->flip();
        $hari = $ada->has(today()->toDateString()) ? today() : today()->subDay();
        $streak = 0;

        while ($ada->has($hari->toDateString())) {
            $streak++;
            $hari = $hari->subDay();
        }

        // Kalender minggu ini: true = latihan, false = tidak, null = belum tiba
        $senin = today()->startOfWeek();
        $mingguIni = [];

        foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $i => $nama) {
            $d = $senin->copy()->addDays($i);
            $mingguIni[$nama] = $d->gt(today()) ? null : $ada->has($d->toDateString());
        }

        // Perbandingan dua minggu
        $rekap = function (Carbon $awal) use ($log) {
            $akhir = $awal->copy()->endOfWeek();
            $data = $log->filter(fn ($l) => Carbon::parse($l->tanggal)->betweenIncluded($awal, $akhir));

            return [
                'Total latihan' => $data->count(),
                'Durasi (menit)' => (int) $data->sum('durasi'),
                'Kalori terbakar (kkal)' => (int) $data->sum('kalori_terbakar'),
                'Jarak (km)' => round((float) $data->sum('jarak'), 2),
            ];
        };

        $ini = $rekap($senin);
        $lalu = $rekap($senin->copy()->subWeek());
        $banding = [];

        foreach ($ini as $label => $nilai) {
            $banding[] = [$label, $nilai, $lalu[$label], round($nilai - $lalu[$label], 2)];
        }

        return view('ringkasan', [
            'streak' => $streak,
            'terpanjang' => $terpanjang,
            'akhirTerpanjang' => $akhirTerpanjang,
            'minggu' => $mingguIni,
            'banding' => $banding,
            'badge' => \App\Support\Badge::untuk($request->user()),
        ]);
    }
}