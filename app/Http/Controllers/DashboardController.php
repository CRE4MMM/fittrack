<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $rekap = fn ($dari, $sampai) => $user->logLatihan()
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->selectRaw('count(*) as total, coalesce(sum(durasi), 0) as durasi, coalesce(sum(kalori_terbakar), 0) as kalori')
            ->first();

        $seninIni = today()->startOfWeek();
        $seninLalu = $seninIni->copy()->subWeek();
        $sampaiLalu = $seninLalu->copy()->addDays(today()->dayOfWeekIso - 1);

        $ini = $rekap($seninIni, $seninIni->copy()->endOfWeek());
        $lalu = $rekap($seninLalu, $sampaiLalu);

        $selisih = fn ($sekarang, $sebelumnya) => [
            'selisih' => (int) $sekarang - (int) $sebelumnya,
            'persen' => (int) $sebelumnya > 0
                ? (int) round(((int) $sekarang - (int) $sebelumnya) / (int) $sebelumnya * 100)
                : null,
        ];

        $daftarTarget = $user->target()
            ->where('tenggat', '>=', today()->toDateString())
            ->orderBy('tenggat')
            ->limit(5)
            ->get()
            ->map(fn ($target) => $target->progres());

        $badge = \App\Support\Badge::untuk($user);

        return view('dashboard', [
            'totalLatihan' => (int) $ini->total,
            'totalDurasi' => (int) $ini->durasi,
            'totalKalori' => (int) $ini->kalori,
            'delta' => [
                $selisih($ini->total, $lalu->total),
                $selisih($ini->durasi, $lalu->durasi),
                $selisih($ini->kalori, $lalu->kalori),
            ],
            'periodeLalu' => today()->isMonday()
                ? 'Senin minggu lalu'
                : 'Senin sampai ' . today()->translatedFormat('l') . ' minggu lalu',
            'daftarTarget' => $daftarTarget,
            'jumlahBadge' => count(array_filter($badge, fn ($b) => $b['diraih'])),
            'totalBadge' => count($badge),
            'badge' => $badge,
        ]);
    }
}