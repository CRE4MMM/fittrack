@php $d = $d ?? []; @endphp
<div class="card">
    <div class="card-body">
        <form method="POST" action="#" onsubmit="event.preventDefault()">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ $d['tanggal'] ?? date('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label for="berat" class="form-label">Berat (kg)</label>
                    <input type="number" step="0.1" id="berat" name="berat" class="form-control" value="{{ $d['berat'] ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="pinggang" class="form-label">Lingkar pinggang (cm)</label>
                    <input type="number" step="0.1" id="pinggang" name="lingkar_pinggang" class="form-control" value="{{ $d['pinggang'] ?? '' }}">
                    <div class="form-text">Boleh dikosongkan.</div>
                </div>
                <div class="col-12">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ $d['catatan'] ?? '' }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('pengukuran-tubuh.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
