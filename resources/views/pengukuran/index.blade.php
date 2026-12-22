@extends('layouts.app')
@section('title', 'Pengukuran tubuh')

@section('content')
@php
    $baru = $daftar->first();
    $lama = $daftar->first(fn ($u) => $u->tanggal->lte(now()->subDays(30)));
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-rulers"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Pengukuran tubuh</h1>
            <p class="text-body-secondary mb-0">Pantau berat badan dan ukuran tubuh</p>
        </div>
    </div>
    <a href="{{ route('pengukuran-tubuh.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah pengukuran</a>
</div>

<div class="row g-3 mb-3">
    @foreach ([
        'Berat terbaru' => $baru ? $baru->berat . ' kg' : '-',
        'Perubahan 30 hari' => $baru && $lama ? sprintf('%+.1f kg', $baru->berat - $lama->berat) : '-',
        'Lingkar pinggang' => $baru?->lingkar_pinggang ? $baru->lingkar_pinggang . ' cm' : '-',
    ] as $label => $nilai)
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-body-secondary">{{ $label }}</div>
                    <div class="fs-3 fw-bold">{{ $nilai }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    @php
        $tinggi = auth()->user()->tinggi_badan;
        $bmi = $baru && $tinggi ? round($baru->berat / (($tinggi / 100) ** 2), 1) : null;

        [$kategori, $warna] = match (true) {
            $bmi === null => [null, null],
            $bmi < 17 => ['Sangat kurus', 'danger'],
            $bmi < 18.5 => ['Kurus', 'warning'],
            $bmi <= 25 => ['Normal', 'success'],
            $bmi <= 27 => ['Gemuk', 'warning'],
            default => ['Obesitas', 'danger'],
        };
    @endphp

    <div class="card mb-3">
        <div class="card-body">
            <div class="text-body-secondary">Indeks massa tubuh (BMI)</div>
            @if ($bmi)
                <div class="fs-3 fw-bold">{{ $bmi }} <span class="badge text-bg-{{ $warna }} fs-6">{{ $kategori }}</span></div>
                <small class="text-body-secondary">Berat {{ $baru->berat }} kg, tinggi {{ $tinggi }} cm. Indikator awal untuk dewasa (bukan ibu hamil), bukan diagnosis.</small>
            @elseif (! $tinggi)
                <div>Isi tinggi badan lewat <a href="{{ route('pengukuran-tubuh.create') }}">Tambah pengukuran</a> untuk melihat BMI.</div>
            @else
                <div>Tambahkan pengukuran berat badan untuk melihat BMI.</div>
            @endif
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Tanggal</th><th>Berat (kg)</th><th>Lingkar pinggang (cm)</th><th>Catatan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($daftar as $u)
                    <tr>
                        <td>{{ $u->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $u->berat }}</td>
                        <td>{{ $u->lingkar_pinggang ?? '-' }}</td>
                        <td>{{ $u->catatan ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pengukuran-tubuh.edit', $u) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah"><i class="bi bi-pencil"></i></a>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-action="{{ route('pengukuran-tubuh.destroy', $u) }}" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection