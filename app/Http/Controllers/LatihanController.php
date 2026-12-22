<?php

namespace App\Http\Controllers;

use App\Models\KategoriLatihan;
use App\Support\Kalori;
use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $cocok = fn ($query) => $query->where('nama_latihan', 'like', "%{$q}%");

        $katalog = KategoriLatihan::query()
            ->whereHas('latihan', $cocok)
            ->with(['latihan' => fn ($query) => $cocok($query)->orderBy('nama_latihan')])
            ->orderBy('nama')
            ->get();

        [$berat, $asumsi] = Kalori::berat($request->user());

        return view('latihan.index', compact('katalog', 'q', 'berat', 'asumsi'));
    }
}