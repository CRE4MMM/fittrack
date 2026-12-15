<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $mingguIni = $request->user()->logLatihan()->whereBetween('tanggal', [
            now()->startOfWeek()->toDateString(),
            now()->endOfWeek()->toDateString(),
        ]);

        return view('dashboard', [
            'totalLatihan' => (clone $mingguIni)->count(),
            'totalDurasi' => (clone $mingguIni)->sum('durasi'),
            'totalKalori' => (clone $mingguIni)->sum('kalori_terbakar'),
        ]);
    }
}
