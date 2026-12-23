<?php

namespace App\Http\Controllers;

use App\Models\KategoriLatihan;
use App\Models\Latihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class LogLatihanController extends Controller
{
    public function index(Request $request)
    {
        $log = $request->user()->logLatihan()
            ->with('latihan.kategori')
            ->when($request->q, fn ($query, $kata) => $query->where(function ($w) use ($kata) {
                $w->where('catatan', 'like', "%{$kata}%")
                  ->orWhereHas('latihan', fn ($l) => $l->where('nama_latihan', 'like', "%{$kata}%"));
            }))
            ->when($request->kategori, fn ($query, $id) => $query->whereHas('latihan', fn ($l) => $l->where('kategori_id', $id)))
            ->when($request->dari, fn ($query, $tanggal) => $query->whereDate('tanggal', '>=', $tanggal))
            ->when($request->sampai, fn ($query, $tanggal) => $query->whereDate('tanggal', '<=', $tanggal))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('log.index', [
            'log' => $log,
            'daftarKategori' => KategoriLatihan::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('log.create');
    }

    public function store(Request $request)
    {
        $data = $this->data($request);

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')->store('foto-bukti', 'public');
        }

        $request->user()->logLatihan()->create($data);
        Alert::success('Berhasil', 'Latihan dicatat.');

        return redirect()->route('log-latihan.index');
    }

    public function edit(Request $request, int $log)
    {
        return view('log.edit', ['log' => $request->user()->logLatihan()->findOrFail($log)]);
    }

    public function update(Request $request, int $log)
    {
        $entri = $request->user()->logLatihan()->findOrFail($log);
        $data = $this->data($request);

        if ($request->boolean('hapus_foto') && $entri->foto_bukti) {
            Storage::disk('public')->delete($entri->foto_bukti);
            $data['foto_bukti'] = null;
        }

        if ($request->hasFile('foto_bukti')) {
            if ($entri->foto_bukti) {
                Storage::disk('public')->delete($entri->foto_bukti);
            }
            $data['foto_bukti'] = $request->file('foto_bukti')->store('foto-bukti', 'public');
        }

        $entri->update($data);
        Alert::success('Berhasil', 'Log latihan diperbarui.');

        return redirect()->route('log-latihan.index');
    }

    public function destroy(Request $request, int $log)
    {
        $entri = $request->user()->logLatihan()->findOrFail($log);

        if ($entri->foto_bukti) {
            Storage::disk('public')->delete($entri->foto_bukti);
        }

        $entri->delete();
        Alert::success('Berhasil', 'Log latihan dihapus.');

        return redirect()->route('log-latihan.index');
    }

    public function hapusMassal(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        // Hanya log milik pengguna ini yang ikut terhapus
        $daftar = $request->user()->logLatihan()->whereIn('id', $data['ids'])->get();

        foreach ($daftar as $entri) {
            if ($entri->foto_bukti) {
                Storage::disk('public')->delete($entri->foto_bukti);
            }

            $entri->delete();
        }

        Alert::success('Berhasil', $daftar->count() . ' log latihan dihapus.');

        return redirect()->route('log-latihan.index');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'latihan_id' => ['required', 'exists:latihan,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'durasi' => ['required', 'integer', 'min:1', 'max:1440'],
            'jarak' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'repetisi' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'jumlah_set' => ['nullable', 'integer', 'between:1,100'],
            'beban' => ['nullable', 'numeric', 'between:0,500'],
        ]);

        $isian = Latihan::findOrFail($data['latihan_id'])->isian();

        foreach (['jarak', 'repetisi', 'jumlah_set', 'beban'] as $kolom) {
            if (! in_array($kolom, $isian)) {
                $data[$kolom] = null;
            }
        }

        $data['kalori_terbakar'] = \App\Support\Kalori::hitung(
            $request->user(),
            Latihan::findOrFail($data['latihan_id']),
            (int) $data['durasi'],
            isset($data['jarak']) ? (float) $data['jarak'] : null,
            $data['tanggal']
        );
        unset($data['foto_bukti']);

        return $data;
    }
}
