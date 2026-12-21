@extends('layouts.app')
@section('title', 'Template latihan')

@section('content')
@php
    $daftar = [
        ['Lari pagi + peregangan', 'Rutinitas pagi hari kerja.', ['Lari 30 menit (4 km)', 'Peregangan 10 menit']],
        ['Latihan kekuatan di rumah', 'Tanpa alat, tiga kali seminggu.', ['Push up 15 menit (60 kali)', 'Sit up 10 menit (40 kali)', 'Squat 10 menit (50 kali)']],
        ['Senam akhir pekan', 'Santai bersama keluarga.', ['Senam aerobik 40 menit', 'Yoga 20 menit']],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-collection"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Template latihan</h1>
            <p class="text-body-secondary mb-0">Susunan latihan yang bisa dipakai ulang</p>
        </div>
    </div>
    <a href="{{ route('template-latihan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat template</a>
</div>

@include('partials.prototipe')

<div class="row g-3">
    @foreach ($daftar as [$nama, $deskripsi, $item])
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">{{ $nama }}</h2>
                    <p class="text-body-secondary small">{{ $deskripsi }}</p>
                    <ul class="mb-0 ps-3">
                        @foreach ($item as $baris)
                            <li>{{ $baris }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalCatat"><i class="bi bi-collection"></i> Catat dari template</button>
                    <a href="{{ route('template-latihan.edit', 1) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="modal fade" id="modalCatat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Catat dari template</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label for="tanggalCatat" class="form-label">Tanggal</label>
                <input type="date" id="tanggalCatat" class="form-control" value="{{ date('Y-m-d') }}">
                <div class="form-text">Setiap latihan di dalam template akan dicatat sebagai satu baris log.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Catat</button>
            </div>
        </div>
    </div>
</div>
@endsection
