<?php

namespace App\Http\Controllers;

use App\Models\Latihan;
use App\Support\Kalori;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class ImporLogController extends Controller
{
    private const MAKS_BARIS = 500;

    public function form()
    {
        return view('log.impor', [
            'latihan' => Latihan::orderBy('nama_latihan')->pluck('nama_latihan'),
        ]);
    }

    public function contoh()
    {
        $isi = "tanggal,latihan,durasi,jarak,repetisi,jumlah_set,beban,catatan\n"
            . today()->subDays(2)->format('Y-m-d') . ",Lari,30,5,,,,Lari pagi\n"
            . today()->subDay()->format('Y-m-d') . ",Squat,20,,10,3,40,Latihan kaki\n";

        return response($isi, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="contoh-impor-log.csv"',
        ]);
    }

    public function proses(Request $request)
    {
        $request->validate([
            'berkas' => ['required', 'file', 'extensions:csv,txt', 'max:1024'],
        ]);

        $teks = file_get_contents($request->file('berkas')->getRealPath());
        $teks = ltrim($teks, "\xEF\xBB\xBF"); // buang BOM dari Excel
        $barisPertama = (string) strtok($teks, "\n");
        $pemisah = substr_count($barisPertama, ';') > substr_count($barisPertama, ',') ? ';' : ',';

        $aliran = fopen('php://temp', 'r+');
        fwrite($aliran, $teks);
        rewind($aliran);

        $judul = array_map(fn ($j) => strtolower(trim((string) $j)), fgetcsv($aliran, 0, $pemisah) ?: []);

        if (array_diff(['tanggal', 'latihan', 'durasi'], $judul)) {
            return back()->withErrors(['berkas' => 'Baris pertama harus berisi judul kolom, minimal: tanggal, latihan, durasi.']);
        }

        $semua = [];
        while (($kolom = fgetcsv($aliran, 0, $pemisah)) !== false) {
            $semua[] = $kolom;
        }
        fclose($aliran);

        if (count($semua) > self::MAKS_BARIS) {
            return back()->withErrors(['berkas' => 'Maksimal ' . self::MAKS_BARIS . ' baris data per impor.']);
        }

        $user = $request->user();
        $daftarLatihan = Latihan::get()->keyBy(fn ($l) => strtolower($l->nama_latihan));
        $siap = [];
        $gagal = [];

        foreach ($semua as $i => $kolom) {
            $nomor = $i + 2; // baris 1 adalah judul

            if (count(array_filter($kolom, fn ($k) => trim((string) $k) !== '')) === 0) {
                continue; // baris kosong
            }

            $data = array_combine($judul, array_pad(array_slice($kolom, 0, count($judul)), count($judul), null));
            $data = array_map(fn ($v) => ($v = trim((string) $v)) === '' ? null : $v, $data);

            foreach (['jarak', 'beban'] as $k) {
                if (isset($data[$k])) {
                    $data[$k] = str_replace(',', '.', $data[$k]);
                }
            }

            $v = Validator::make($data, [
                'latihan' => ['required'],
                'durasi' => ['required', 'integer', 'min:1', 'max:1440'],
                'jarak' => ['nullable', 'numeric', 'min:0', 'max:9999'],
                'repetisi' => ['nullable', 'integer', 'min:0', 'max:100000'],
                'jumlah_set' => ['nullable', 'integer', 'between:1,100'],
                'beban' => ['nullable', 'numeric', 'between:0,500'],
                'catatan' => ['nullable', 'string', 'max:1000'],
            ]);

            if ($v->fails()) {
                $gagal[] = "Baris {$nomor}: " . $v->errors()->first();
                continue;
            }

            $tanggal = $this->tanggal($data['tanggal'] ?? null);

            if (! $tanggal) {
                $gagal[] = "Baris {$nomor}: tanggal tidak valid (pakai 2026-12-20 atau 20/12/2026).";
                continue;
            }

            if ($tanggal > today()->toDateString()) {
                $gagal[] = "Baris {$nomor}: tanggal tidak boleh di masa depan.";
                continue;
            }

            $latihan = $daftarLatihan[strtolower($data['latihan'])] ?? null;

            if (! $latihan) {
                $gagal[] = "Baris {$nomor}: latihan '{$data['latihan']}' tidak ada di Daftar latihan.";
                continue;
            }

            // Kolom yang tidak relevan untuk jenis latihan ini dikosongkan
            foreach (['jarak', 'repetisi', 'jumlah_set', 'beban'] as $k) {
                if (! in_array($k, $latihan->isian())) {
                    $data[$k] = null;
                }
            }

            $siap[] = [
                'latihan_id' => $latihan->id,
                'tanggal' => $tanggal,
                'durasi' => (int) $data['durasi'],
                'jarak' => $data['jarak'] ?? null,
                'repetisi' => $data['repetisi'] ?? null,
                'jumlah_set' => $data['jumlah_set'] ?? null,
                'beban' => $data['beban'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'kalori_terbakar' => Kalori::hitung(
                    $user,
                    $latihan,
                    (int) $data['durasi'],
                    isset($data['jarak']) ? (float) $data['jarak'] : null,
                    $tanggal
                ),
            ];
        }

        if ($siap) {
            DB::transaction(fn () => $user->logLatihan()->createMany($siap));
        }

        if ($siap && ! $gagal) {
            Alert::success('Berhasil', count($siap) . ' latihan diimpor.');

            return redirect()->route('log-latihan.index');
        }

        return redirect()->route('log-latihan.impor')
            ->with('hasil', ['tersimpan' => count($siap), 'gagal' => $gagal]);
    }

    // Menerima Y-m-d, d/m/Y, atau d-m-Y (dua digit hari dan bulan); null bila tidak valid
    private function tanggal(?string $nilai): ?string
    {
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y'] as $format) {
            try {
                $t = Carbon::createFromFormat('!' . $format, (string) $nilai);
            } catch (\Throwable) {
                continue;
            }

            if ($t && $t->format($format) === $nilai) {
                return $t->toDateString();
            }
        }

        return null;
    }
}