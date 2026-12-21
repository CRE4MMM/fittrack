@extends('layouts.app')
@section('title', 'Rekor pribadi')

@section('content')
@php
    $rekor = [
        ['Lari', '60 menit (02/11/2026)', '10,2 km (02/11/2026)', '600 kkal (02/11/2026)'],
        ['Jalan kaki', '90 menit (15/11/2026)', '7,5 km (15/11/2026)', '360 kkal (15/11/2026)'],
        ['Bersepeda', '120 menit (22/11/2026)', '35 km (22/11/2026)', '840 kkal (22/11/2026)'],
        ['Push up', '25 menit (09/12/2026)', '-', '175 kkal (09/12/2026)'],
    ];
@endphp

<div class="d-flex align-items-center gap-3 mb-4">
    <span class="stat-icon accent"><i class="bi bi-trophy"></i></span>
    <div>
        <h1 class="fit-title h3 mb-0">Rekor pribadi</h1>
        <p class="text-body-secondary mb-0">Pencapaian terbaikmu</p>
    </div>
</div>

@include('partials.prototipe')

<div class="row g-3 mb-3">
    @foreach (['Durasi terpanjang' => ['120 menit', 'Bersepeda'], 'Jarak terjauh' => ['35 km', 'Bersepeda'], 'Kalori tertinggi' => ['840 kkal', 'Bersepeda']] as $label => [$nilai, $latihan])
        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-body-secondary"><i class="bi bi-trophy"></i> {{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $nilai }}</div>
                    <small class="text-body-secondary">{{ $latihan }}</small>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body pb-0"><h2 class="h5">Rekor per jenis latihan</h2></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Latihan</th><th>Durasi terpanjang</th><th>Jarak terjauh</th><th>Kalori tertinggi</th></tr></thead>
            <tbody>
                @foreach ($rekor as [$latihan, $durasi, $jarak, $kalori])
                    <tr><td class="fw-semibold">{{ $latihan }}</td><td>{{ $durasi }}</td><td>{{ $jarak }}</td><td>{{ $kalori }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
