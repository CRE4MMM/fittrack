@extends('layouts.app')
@section('title', 'Daftar latihan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-list-ul"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Daftar latihan</h1>
            <p class="text-body-secondary mb-0">Pilih latihan dan lihat perkiraan kalorinya sebelum mencatat</p>
        </div>
    </div>
    <form method="GET" action="{{ route('latihan.index') }}" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari latihan" aria-label="Cari latihan">
        <button class="btn btn-outline-primary">Cari</button>
    </form>
</div>

<div class="alert alert-info">
    <strong>Cara pakai:</strong> cari latihan, bandingkan perkiraan kalori 30 menit, lalu tekan <strong>Catat</strong> untuk memasukkannya ke log.
    <div class="mt-1">
        Dihitung untuk berat {{ $berat }} kg
        @if ($asumsi)
            (asumsi). <a href="{{ route('pengukuran-tubuh.create') }}">Isi berat badanmu</a> agar lebih sesuai.
        @else
            (pengukuran terakhirmu).
        @endif
    </div>
</div>

<div class="row g-3">
    @forelse ($katalog as $kategori)
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header fw-semibold">{{ $kategori->nama }}</div>
                <ul class="list-group list-group-flush">
                    @foreach ($kategori->latihan as $l)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div>{{ $l->nama_latihan }}</div>
                                <small class="text-body-secondary">&plusmn; {{ round(\App\Support\Kalori::met($l, 30) * $berat / 2) }} kkal / 30 menit</small>
                            </div>
                            <a href="{{ route('log-latihan.create', ['latihan_id' => $l->id]) }}" class="btn btn-sm btn-outline-primary">Catat</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @empty
        <p class="text-body-secondary">Latihan tidak ditemukan.</p>
    @endforelse
</div>

<p class="small text-body-secondary mt-3">
    Kalori = MET &times; berat (kg) &times; durasi (jam). Sumber MET:
    <a href="https://pacompendium.com" target="_blank" rel="noopener">2024 Adult Compendium of Physical Activities</a>.
    Angka ini perkiraan, bukan pengukuran medis.
</p>
@endsection