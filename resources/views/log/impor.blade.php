@extends('layouts.app')
@section('title', 'Impor log latihan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-upload"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Impor log latihan</h1>
            <p class="text-body-secondary mb-0">Masukkan banyak latihan sekaligus dari file CSV</p>
        </div>
    </div>
    <a href="{{ route('log-latihan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

@if (session('hasil'))
    @php $hasil = session('hasil'); @endphp
    <div class="alert alert-{{ $hasil['tersimpan'] > 0 ? 'success' : 'warning' }}">
        <strong>{{ $hasil['tersimpan'] }} latihan diimpor</strong>, {{ count($hasil['gagal']) }} baris dilewati.
        @if ($hasil['gagal'])
            <ul class="mb-0 mt-2">
                @foreach (array_slice($hasil['gagal'], 0, 20) as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
            @if (count($hasil['gagal']) > 20)
                <div class="mt-1">dan {{ count($hasil['gagal']) - 20 }} baris lain.</div>
            @endif
        @endif
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <form method="POST" action="{{ route('log-latihan.impor.proses') }}" enctype="multipart/form-data" class="card h-100">
            @csrf
            <div class="card-body">
                <h2 class="h5">Unggah file</h2>
                <p class="text-body-secondary">Format <strong>.csv</strong>, maksimal 500 baris dan 1 MB.</p>
                <label for="berkas" class="form-label">File CSV</label>
                <input type="file" id="berkas" name="berkas" accept=".csv,.txt" class="form-control @error('berkas') is-invalid @enderror" required>
                @error('berkas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="alert alert-warning small mt-3 mb-0">
                    Mengunggah file yang sama dua kali membuat log ganda. Periksa Log latihan sebelum mengimpor ulang.
                </div>
            </div>
            <div class="card-footer d-flex flex-wrap justify-content-between gap-2">
                <a href="{{ route('log-latihan.impor.contoh') }}" class="btn btn-outline-secondary"><i class="bi bi-download"></i> Unduh contoh CSV</a>
                <button class="btn btn-primary"><i class="bi bi-upload"></i> Impor</button>
            </div>
        </form>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Format kolom</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Kolom</th><th>Wajib</th><th>Isi</th></tr></thead>
                        <tbody>
                            <tr><td><code>tanggal</code></td><td>Ya</td><td>2026-12-20 atau 20/12/2026</td></tr>
                            <tr><td><code>latihan</code></td><td>Ya</td><td>Nama dari daftar di bawah</td></tr>
                            <tr><td><code>durasi</code></td><td>Ya</td><td>Menit, 1 sampai 1440</td></tr>
                            <tr><td><code>jarak</code></td><td>Tidak</td><td>km (latihan yang memakai jarak)</td></tr>
                            <tr><td><code>repetisi</code></td><td>Tidak</td><td>Bilangan bulat</td></tr>
                            <tr><td><code>jumlah_set</code></td><td>Tidak</td><td>1 sampai 100</td></tr>
                            <tr><td><code>beban</code></td><td>Tidak</td><td>kg, 0 sampai 500</td></tr>
                            <tr><td><code>catatan</code></td><td>Tidak</td><td>Teks bebas</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="small text-body-secondary mb-2">Nama latihan yang dikenali:</div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach ($latihan as $nama)
                        <span class="fit-chip">{{ $nama }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection