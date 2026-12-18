<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $mingguIni = $user->logLatihan()->whereBetween('tanggal', [
            now()->startOfWeek()->toDateString(),
            now()->endOfWeek()->toDateString(),
        ]);

        $daftarTarget = $user->target()
            ->where('tenggat', '>=', today()->toDateString())
            ->orderBy('tenggat')
            ->limit(5)
            ->get()
            ->map(fn ($target) => $target->progres());

        return view('dashboard', [
            'totalLatihan' => (clone $mingguIni)->count(),
            'totalDurasi' => (clone $mingguIni)->sum('durasi'),
            'totalKalori' => (clone $mingguIni)->sum('kalori_terbakar'),
            'daftarTarget' => $daftarTarget,
        ]);
    }
}
