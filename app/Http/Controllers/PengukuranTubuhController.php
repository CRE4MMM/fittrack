<?php

namespace App\Http\Controllers;

use App\Models\PengukuranTubuh;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class PengukuranTubuhController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent($request->user()->pengukuranTubuh()->getQuery())
                ->editColumn('tanggal', fn ($u) => $u->tanggal->format('d/m/Y'))
                ->editColumn('lingkar_pinggang', fn ($u) => $u->lingkar_pinggang ?? '-')
                ->editColumn('catatan', fn ($u) => $u->catatan ?? '-')
                ->addColumn('pilih', fn ($u) => '<input type="checkbox" class="pilih-baris" value="' . $u->id . '">')
                ->addColumn('aksi', fn ($u) => view('pengukuran._aksi', compact('u'))->render())
                ->rawColumns(['pilih', 'aksi'])
                ->toJson();
        }

        $daftar = PengukuranTubuh::where('user_id', auth()->id())
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('pengukuran.index', compact('daftar'));
    }

    public function create()
    {
        return view('pengukuran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $this->simpanTinggi($request);
        PengukuranTubuh::create($data + ['user_id' => auth()->id()]);
        Alert::success('Berhasil', 'Pengukuran ditambahkan.');

        return redirect()->route('pengukuran-tubuh.index');
    }

    public function edit(PengukuranTubuh $pengukuran)
    {
        $this->milikSendiri($pengukuran);

        return view('pengukuran.edit', compact('pengukuran'));
    }

    public function update(Request $request, PengukuranTubuh $pengukuran)
    {
        $this->milikSendiri($pengukuran);
        $data = $request->validate($this->aturan());
        $this->simpanTinggi($request);
        $pengukuran->update($data);
        Alert::success('Berhasil', 'Pengukuran diperbarui.');

        return redirect()->route('pengukuran-tubuh.index');
    }

    public function destroy(PengukuranTubuh $pengukuran)
    {
        $this->milikSendiri($pengukuran);
        $pengukuran->delete();
        Alert::success('Berhasil', 'Pengukuran dihapus.');

        return redirect()->route('pengukuran-tubuh.index');
    }

    public function hapusMassal(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        // Hanya pengukuran milik pengguna ini yang ikut terhapus
        $jumlah = $request->user()->pengukuranTubuh()->whereIn('id', $data['ids'])->delete();
        Alert::success('Berhasil', $jumlah . ' pengukuran dihapus.');

        return redirect()->route('pengukuran-tubuh.index');
    }

    private function simpanTinggi(Request $request): void
    {
        $v = $request->validate(['tinggi_badan' => ['nullable', 'integer', 'between:50,250']]);

        if (! empty($v['tinggi_badan'])) {
            $request->user()->forceFill(['tinggi_badan' => $v['tinggi_badan']])->save();
        }
    }

    private function milikSendiri(PengukuranTubuh $pengukuran): void
    {
        abort_unless((int) $pengukuran->user_id === (int) auth()->id(), 404);
    }

    private function aturan(): array
    {
        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'berat' => ['required', 'numeric', 'between:20,400'],
            'lingkar_pinggang' => ['nullable', 'numeric', 'between:30,300'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}