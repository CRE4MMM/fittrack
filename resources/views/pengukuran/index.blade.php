@extends('layouts.app')
@section('title', 'Pengukuran tubuh')

@section('content')
@php
    $ukuran = [
        ['19/12/2026', '66,5', '78', 'Pagi, sebelum sarapan'],
        ['12/12/2026', '67,0', '79', '-'],
        ['05/12/2026', '67,8', '80', 'Setelah libur akhir pekan'],
        ['28/11/2026', '68,2', '81', '-'],
    ];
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

@include('partials.prototipe')

<div class="row g-3 mb-3">
    @foreach (['Berat terbaru' => '66,5 kg', 'Perubahan 30 hari' => '-1,7 kg', 'Lingkar pinggang' => '78 cm'] as $label => $nilai)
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
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Tanggal</th><th>Berat (kg)</th><th>Lingkar pinggang (cm)</th><th>Catatan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($ukuran as [$tanggal, $berat, $pinggang, $catatan])
                    <tr>
                        <td>{{ $tanggal }}</td>
                        <td>{{ $berat }}</td>
                        <td>{{ $pinggang }}</td>
                        <td>{{ $catatan }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pengukuran-tubuh.edit', 1) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah"><i class="bi bi-pencil"></i></a>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
