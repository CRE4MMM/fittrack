@php $item = $target ?? null; @endphp
<div class="card">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $item ? route('target.update', $item) : route('target.store') }}">
            @csrf
            @if ($item) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="jenis" class="form-label">Jenis target</label>
                    <select id="jenis" name="jenis_target" class="form-select">
                        @foreach (\App\Models\Target::JENIS as $kunci => $info)
                            <option value="{{ $kunci }}" @selected(old('jenis_target', $item?->jenis_target) === $kunci)>{{ $info['label'] }} ({{ $info['satuan'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="nilai" class="form-label">Nilai target</label>
                    <input type="number" step="0.01" id="nilai" name="nilai_target" class="form-control" value="{{ old('nilai_target', $item?->nilai_target) }}">
                </div>
                <div class="col-md-4">
                    <label for="tenggat" class="form-label">Tenggat</label>
                    <input type="date" id="tenggat" name="tenggat" class="form-control" value="{{ old('tenggat', $item?->tenggat->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="form-text mt-2">Status dihitung otomatis dari data latihan dan pengukuran.</div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('target.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>