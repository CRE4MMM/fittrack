<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RekorController extends Controller
{
    public function __invoke(Request $request)
    {
        $log = $request->user()->logLatihan()->with('latihan')->orderBy('tanggal')->get();

        // Log dengan nilai terbesar; null kalau tidak ada nilai di atas 0
        $terbaik = fn ($data, $kolom) => $data
            ->filter(fn ($l) => $l->{$kolom} > 0)
            ->sortByDesc(fn ($l) => (float) $l->{$kolom})
            ->first();

        $utama = [
            'Durasi terpanjang' => ['durasi', 'menit', $terbaik($log, 'durasi')],
            'Jarak terjauh' => ['jarak', 'km', $terbaik($log, 'jarak')],
            'Kalori tertinggi' => ['kalori_terbakar', 'kkal', $terbaik($log, 'kalori_terbakar')],
            'Repetisi terbanyak' => ['repetisi', 'kali', $terbaik($log, 'repetisi')],
        ];

        $perLatihan = $log->groupBy('latihan_id')
            ->map(fn ($data) => [
                'nama' => $data->first()->latihan->nama_latihan,
                'durasi' => $terbaik($data, 'durasi'),
                'jarak' => $terbaik($data, 'jarak'),
                'kalori' => $terbaik($data, 'kalori_terbakar'),
                'repetisi' => $terbaik($data, 'repetisi'),
            ])
            ->sortBy('nama')
            ->values();

        return view('rekor', compact('utama', 'perLatihan'));
    }
}