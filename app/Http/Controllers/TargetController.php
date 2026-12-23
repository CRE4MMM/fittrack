<?php

namespace App\Http\Controllers;

use App\Models\Target;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class TargetController extends Controller
{
    public function index()
    {
        $daftar = Target::where('user_id', auth()->id())
            ->orderBy('tenggat')
            ->get();

        return view('target.index', compact('daftar'));
    }

    public function create()
    {
        return view('target.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true));
        Target::create($data + ['user_id' => auth()->id()]);
        Alert::success('Berhasil', 'Target ditambahkan.');

        return redirect()->route('target.index');
    }

    public function edit(Target $target)
    {
        $this->milikSendiri($target);

        return view('target.edit', compact('target'));
    }

    public function update(Request $request, Target $target)
    {
        $this->milikSendiri($target);
        $target->update($request->validate($this->aturan(false)));
        Alert::success('Berhasil', 'Target diperbarui.');

        return redirect()->route('target.index');
    }

    public function destroy(Target $target)
    {
        $this->milikSendiri($target);
        $target->delete();
        Alert::success('Berhasil', 'Target dihapus.');

        return redirect()->route('target.index');
    }

    public function hapusMassal(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        // Hanya target milik pengguna ini yang ikut terhapus
        $jumlah = $request->user()->target()->whereIn('id', $data['ids'])->delete();
        Alert::success('Berhasil', $jumlah . ' target dihapus.');

        return redirect()->route('target.index');
    }

    private function milikSendiri(Target $target): void
    {
        abort_unless((int) $target->user_id === (int) auth()->id(), 404);
    }

    private function aturan(bool $baru): array
    {
        $tenggat = ['required', 'date'];

        if ($baru) {
            $tenggat[] = 'after_or_equal:today';
        }

        return [
            'jenis_target' => ['required', Rule::in(array_keys(Target::JENIS))],
            'nilai_target' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'tenggat' => $tenggat,
        ];
    }
}