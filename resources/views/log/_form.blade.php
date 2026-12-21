@php $d = $d ?? []; @endphp
<div class="card">
    <div class="card-body">
        <form method="POST" action="#" enctype="multipart/form-data" onsubmit="event.preventDefault()">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="latihan" class="form-label">Latihan</label>
                    <select id="latihan" name="latihan_id" class="form-select">
                        @include('partials.opsi-latihan', ['dipilih' => $d['latihan'] ?? null])
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ $d['tanggal'] ?? date('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label for="durasi" class="form-label">Durasi (menit)</label>
                    <input type="number" id="durasi" name="durasi" class="form-control" min="1" value="{{ $d['durasi'] ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="jarak" class="form-label">Jarak (km)</label>
                    <input type="number" step="0.01" id="jarak" name="jarak" class="form-control" value="{{ $d['jarak'] ?? '' }}">
                    <div class="form-text">Untuk jalan, lari, dan bersepeda.</div>
                </div>
                <div class="col-md-4">
                    <label for="repetisi" class="form-label">Repetisi (kali)</label>
                    <input type="number" id="repetisi" name="repetisi" class="form-control" value="{{ $d['repetisi'] ?? '' }}">
                    <div class="form-text">Untuk push up, sit up, dan sejenisnya.</div>
                </div>
                <div class="col-md-6">
                    <label for="kalori" class="form-label">Kalori terbakar (kkal)</label>
                    <input type="number" id="kalori" class="form-control" value="{{ $d['kalori'] ?? '' }}" readonly>
                    <div class="form-text">Dihitung otomatis dari durasi dikali kalori per menit latihan.</div>
                </div>
                <div class="col-md-6">
                    <label for="foto" class="form-label">Foto bukti</label>
                    <input type="file" id="foto" name="foto_bukti" accept="image/*" class="form-control">
                    <div class="form-text">
                        @if (! empty($d['foto']))
                            Foto saat ini: {{ $d['foto'] }}. Pilih file baru untuk menggantinya.
                        @else
                            JPG, PNG, atau WebP, maksimal 2 MB. Boleh dikosongkan.
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ $d['catatan'] ?? '' }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('log-latihan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>