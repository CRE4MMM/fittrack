@extends('layouts.app')
@section('title', 'Rekor pribadi')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <span class="stat-icon accent"><i class="bi bi-trophy"></i></span>
    <div>
        <h1 class="fit-title h3 mb-0">Rekor pribadi</h1>
        <p class="text-body-secondary mb-0">Pencapaian terbaikmu</p>
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach ($utama as $label => [$kolom, $satuan, $item])
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-body-secondary"><i class="bi bi-trophy"></i> {{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $item ? (float) $item->{$kolom} . ' ' . $satuan : '-' }}</div>
                    <small class="text-body-secondary">
                        {{ $item ? $item->latihan->nama_latihan . ', ' . $item->tanggal->format('d/m/Y') : 'Belum ada data' }}
                    </small>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body pb-0"><h2 class="h5">Rekor per jenis latihan</h2></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Latihan</th><th>Durasi terpanjang</th><th>Jarak terjauh</th><th>Kalori tertinggi</th><th>Repetisi terbanyak</th></tr></thead>
            <tbody>
                @forelse ($perLatihan as $r)
                    <tr>
                        <td class="fw-semibold">{{ $r['nama'] }}</td>
                        <td>{{ $r['durasi'] ? $r['durasi']->durasi . ' menit (' . $r['durasi']->tanggal->format('d/m/Y') . ')' : '-' }}</td>
                        <td>{{ $r['jarak'] ? (float) $r['jarak']->jarak . ' km (' . $r['jarak']->tanggal->format('d/m/Y') . ')' : '-' }}</td>
                        <td>{{ $r['kalori'] ? $r['kalori']->kalori_terbakar . ' kkal (' . $r['kalori']->tanggal->format('d/m/Y') . ')' : '-' }}</td>
                        <td>{{ $r['repetisi'] ? $r['repetisi']->repetisi . ' kali (' . $r['repetisi']->tanggal->format('d/m/Y') . ')' : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary">Belum ada latihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection