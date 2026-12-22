@php $item = $pengukuran ?? null; @endphp
<div class="card">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $item ? route('pengukuran-tubuh.update', $item) : route('pengukuran-tubuh.store') }}">
            @csrf
            @if ($item) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', $item?->tanggal->format('Y-m-d') ?? date('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label for="berat" class="form-label">Berat (kg)</label>
                    <input type="number" step="0.01" id="berat" name="berat" class="form-control" value="{{ old('berat', $item?->berat) }}">
                </div>
                <div class="col-md-4">
                    <label for="tinggi" class="form-label">Tinggi badan (cm)</label>
                    <input type="number" id="tinggi" name="tinggi_badan" min="50" max="250" class="form-control" value="{{ old('tinggi_badan', auth()->user()->tinggi_badan) }}">
                    <div class="form-text">Untuk menghitung BMI.</div>
                </div>
                <div class="col-md-4">
                    <label for="pinggang" class="form-label">Lingkar pinggang (cm)</label>
                    <input type="number" step="0.01" id="pinggang" name="lingkar_pinggang" class="form-control" value="{{ old('lingkar_pinggang', $item?->lingkar_pinggang) }}">
                    <div class="form-text">Boleh dikosongkan.</div>
                </div>
                <div class="col-12">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ old('catatan', $item?->catatan) }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('pengukuran-tubuh.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>