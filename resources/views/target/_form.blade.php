@php $d = $d ?? []; @endphp
<div class="card">
    <div class="card-body">
        <form method="POST" action="#" onsubmit="event.preventDefault()">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="jenis" class="form-label">Jenis target</label>
                    <select id="jenis" name="jenis_target" class="form-select">
                        @foreach (\App\Models\Target::JENIS as $kunci => $info)
                            <option value="{{ $kunci }}" @selected(($d['jenis'] ?? null) === $kunci)>{{ $info['label'] }} ({{ $info['satuan'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="nilai" class="form-label">Nilai target</label>
                    <input type="number" step="0.01" id="nilai" name="nilai_target" class="form-control" value="{{ $d['nilai'] ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="tenggat" class="form-label">Tenggat</label>
                    <input type="date" id="tenggat" name="tenggat" class="form-control" value="{{ $d['tenggat'] ?? '' }}">
                </div>
            </div>
            <div class="form-text mt-2">Status tercapai atau belum dihitung otomatis dari data latihan dan pengukuran, jadi tidak diisi di sini.</div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('target.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
