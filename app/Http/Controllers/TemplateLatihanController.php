<?php

namespace App\Http\Controllers;

use App\Models\Latihan;
use App\Models\TemplateLatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class TemplateLatihanController extends Controller
{
    public function index(Request $request)
    {
        $daftar = $request->user()->templateLatihan()
            ->with('item.latihan')->orderBy('nama_template')->get();

        return view('template.index', compact('daftar'));
    }

    public function create()
    {
        return view('template.create');
    }

    public function store(Request $request)
    {
        $data = $this->data($request);

        DB::transaction(function () use ($request, $data) {
            $template = $request->user()->templateLatihan()->create($data['template']);
            $template->item()->createMany($data['item']);
        });

        Alert::success('Berhasil', 'Template disimpan.');

        return redirect()->route('template-latihan.index');
    }

    public function edit(Request $request, int $id)
    {
        $template = $request->user()->templateLatihan()->with('item')->findOrFail($id);

        return view('template.edit', compact('template'));
    }

    public function update(Request $request, int $id)
    {
        $template = $request->user()->templateLatihan()->findOrFail($id);
        $data = $this->data($request);

        DB::transaction(function () use ($template, $data) {
            $template->update($data['template']);
            $template->item()->delete();
            $template->item()->createMany($data['item']);
        });

        Alert::success('Berhasil', 'Template diperbarui.');

        return redirect()->route('template-latihan.index');
    }

    public function destroy(Request $request, int $id)
    {
        $request->user()->templateLatihan()->findOrFail($id)->delete();
        Alert::success('Berhasil', 'Template dihapus.');

        return redirect()->route('template-latihan.index');
    }

    public function catat(Request $request)
    {
        $input = $request->validate([
            'template_id' => ['required', 'integer'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $template = $request->user()->templateLatihan()
            ->with('item.latihan')->findOrFail($input['template_id']);

        DB::transaction(function () use ($request, $template, $input) {
            foreach ($template->item as $i) {
                $request->user()->logLatihan()->create([
                    'latihan_id' => $i->latihan_id,
                    'tanggal' => $input['tanggal'],
                    'durasi' => $i->durasi_default,
                    'jarak' => $i->jarak_default,
                    'repetisi' => $i->repetisi_default,
                    'kalori_terbakar' => \App\Support\Kalori::hitung(
                        $request->user(),
                        $i->latihan,
                        (int) $i->durasi_default,
                        $i->jarak_default ? (float) $i->jarak_default : null,
                        $input['tanggal']
                    ),
                ]);
            }
        });

        Alert::success('Berhasil', 'Latihan dari template dicatat.');

        return redirect()->route('log-latihan.index');
    }

    private function data(Request $request): array
    {
        $v = $request->validate([
            'nama_template' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'item_latihan' => ['required', 'array', 'min:1'],
            'item_latihan.*' => ['required', 'exists:latihan,id'],
            'item_durasi.*' => ['required', 'integer', 'between:1,1440'],
            'item_jarak.*' => ['nullable', 'numeric', 'between:0,9999'],
            'item_repetisi.*' => ['nullable', 'integer', 'between:0,100000'],
        ]);

        $item = [];

        foreach ($v['item_latihan'] as $i => $latihanId) {
            $item[] = [
                'latihan_id' => $latihanId,
                'durasi_default' => $request->input("item_durasi.$i"),
                'jarak_default' => $request->input("item_jarak.$i"),
                'repetisi_default' => $request->input("item_repetisi.$i"),
            ];
        }

        return [
            'template' => ['nama_template' => $v['nama_template'], 'deskripsi' => $v['deskripsi'] ?? null],
            'item' => $item,
        ];
    }
}