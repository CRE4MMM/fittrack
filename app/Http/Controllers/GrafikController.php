<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class GrafikController extends Controller
{
    public function __invoke(Request $request)
    {
        $minggu = (int) $request->query('minggu', 8);
        $minggu = in_array($minggu, [4, 8, 12], true) ? $minggu : 8;
        $awal = today()->startOfWeek()->subWeeks($minggu - 1);
        $user = $request->user();

        $ukuran = $user->pengukuranTubuh()
            ->whereDate('tanggal', '>=', $awal)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $log = $user->logLatihan()
            ->whereDate('tanggal', '>=', $awal)
            ->get(['tanggal', 'durasi'])
            ->groupBy(fn ($l) => Carbon::parse($l->tanggal)->startOfWeek()->toDateString());

        $daftarMinggu = collect(range(0, $minggu - 1))
            ->map(fn ($i) => $awal->copy()->addWeeks($i));

        return view('grafik', [
            'minggu' => $minggu,
            'labelBerat' => $ukuran->map(fn ($u) => $u->tanggal->format('d/m')),
            'dataBerat' => $ukuran->map(fn ($u) => (float) $u->berat),
            'labelDurasi' => $daftarMinggu->map(fn ($m) => $m->format('d/m')),
            'dataDurasi' => $daftarMinggu->map(
                fn ($m) => (int) ($log->get($m->toDateString())?->sum('durasi') ?? 0)
            ),
        ]);
    }
}