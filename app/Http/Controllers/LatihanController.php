<?php

namespace App\Http\Controllers;

use App\Models\KategoriLatihan;
use App\Models\Latihan;
use App\Support\Kalori;
use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function __invoke(Request $request)
    {
        [$berat, $asumsi] = Kalori::berat($request->user());

        $latihan = Latihan::with('kategori')
            ->orderBy('nama_latihan')
            ->get()
            ->map(fn ($l) => [
                'id' => $l->id,
                'nama' => $l->nama_latihan,
                'kategori' => $l->kategori->nama,
                'isian' => $l->isian(),
                'kalori' => (int) round(Kalori::met($l, 30) * $berat / 2),
            ]);

        return view('latihan.index', [
            'latihan' => $latihan,
            'daftarKategori' => KategoriLatihan::orderBy('nama')->pluck('nama'),
            'berat' => $berat,
            'asumsi' => $asumsi,
        ]);
    }
}