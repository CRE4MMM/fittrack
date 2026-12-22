<?php

namespace App\Http\Controllers;

use App\Exports\RiwayatExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RiwayatController extends Controller
{
    public function index()
    {
        return view('riwayat');
    }

    public function unduh(Request $request)
    {
        $sampai = ['required', 'date'];

        if ($request->filled('dari')) {
            $sampai[] = 'after_or_equal:dari';
        }

        $input = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => $sampai,
            'data' => ['required', 'array'],
            'data.*' => ['in:log,ukur,target'],
            'format' => ['required', 'in:pdf,xlsx'],
        ]);

        $user = $request->user();
        $rentang = fn ($q) => $q
            ->when($input['dari'] ?? null, fn ($w, $d) => $w->whereDate('tanggal', '>=', $d))
            ->whereDate('tanggal', '<=', $input['sampai'])
            ->orderBy('tanggal');

        $bagian = [];

        if (in_array('log', $input['data'])) {
            $bagian['Log latihan'] = [
                ['Tanggal', 'Latihan', 'Durasi (menit)', 'Jarak (km)', 'Repetisi', 'Kalori', 'Catatan'],
                $rentang($user->logLatihan()->with('latihan'))->get()->map(fn ($l) => [
                    $l->tanggal->format('d/m/Y'),
                    $l->latihan->nama_latihan,
                    $l->durasi,
                    $l->jarak ?? '-',
                    $l->repetisi ?? '-',
                    $l->kalori_terbakar,
                    $l->catatan ?? '-',
                ])->all(),
            ];
        }

        if (in_array('ukur', $input['data'])) {
            $bagian['Pengukuran tubuh'] = [
                ['Tanggal', 'Berat (kg)', 'Lingkar pinggang (cm)', 'Catatan'],
                $rentang($user->pengukuranTubuh())->get()->map(fn ($u) => [
                    $u->tanggal->format('d/m/Y'),
                    $u->berat,
                    $u->lingkar_pinggang ?? '-',
                    $u->catatan ?? '-',
                ])->all(),
            ];
        }

        if (in_array('target', $input['data'])) {
            $bagian['Target'] = [
                ['Jenis', 'Target', 'Sekarang', 'Satuan', 'Progres (%)', 'Tenggat'],
                $user->target()->orderBy('tenggat')->get()->map(function ($t) {
                    $p = $t->progres();

                    return [$p['label'], $p['target'], $p['sekarang'] ?? '-', $p['satuan'], $p['persen'], $p['tenggat']->format('d/m/Y')];
                })->all(),
            ];
        }

        $nama = 'riwayat-fittrack-' . today()->format('Y-m-d');

        if ($input['format'] === 'xlsx') {
            return Excel::download(new RiwayatExport($bagian), $nama . '.xlsx');
        }

        return Pdf::loadView('pdf.riwayat', ['bagian' => $bagian, 'pengguna' => $user->nama])
            ->setPaper('a4', 'landscape')
            ->download($nama . '.pdf');
    }
}