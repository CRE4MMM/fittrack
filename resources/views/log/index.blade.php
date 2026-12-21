@extends('layouts.app')
@section('title', 'Log latihan')

@section('content')
@php
    $log = [
        ['19/12/2026', 'Lari', 'Kardio', 30, '4,5 km', 300, true],
        ['18/12/2026', 'Push up', 'Kekuatan', 15, '60 kali', 105, false],
        ['17/12/2026', 'Yoga', 'Senam & Fleksibilitas', 40, '-', 120, false],
        ['16/12/2026', 'Jalan kaki', 'Kardio', 45, '3,2 km', 180, true],
        ['14/12/2026', 'Bersepeda', 'Kardio', 60, '15 km', 420, false],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Log latihan</h1>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalTemplate">
            <i class="bi bi-collection"></i> Catat dari template
        </button>
        <a href="{{ route('log-latihan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat latihan</a>
    </div>
</div>

@include('partials.prototipe')

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <input type="search" class="form-control" placeholder="Cari latihan atau catatan" aria-label="Cari">
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select" aria-label="Kategori">
                    <option>Semua kategori</option>
                    <option>Kardio</option>
                    <option>Kekuatan</option>
                    <option>Senam &amp; Fleksibilitas</option>
                </select>
            </div>
            <div class="col-6 col-md-2"><input type="date" class="form-control" aria-label="Dari tanggal"></div>
            <div class="col-6 col-md-2"><input type="date" class="form-control" aria-label="Sampai tanggal"></div>
            <div class="col-6 col-md-2"><button class="btn btn-outline-primary w-100">Terapkan</button></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th><th>Latihan</th><th>Durasi</th><th>Jarak / repetisi</th>
                    <th>Kalori</th><th>Bukti</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($log as [$tanggal, $latihan, $kategori, $durasi, $jarak, $kalori, $foto])
                    <tr>
                        <td>{{ $tanggal }}</td>
                        <td>{{ $latihan }}<div class="small text-body-secondary">{{ $kategori }}</div></td>
                        <td>{{ $durasi }} menit</td>
                        <td>{{ $jarak }}</td>
                        <td>{{ $kalori }} kkal</td>
                        <td>{!! $foto ? '<i class="bi bi-image text-success"></i>' : '<span class="text-body-secondary">-</span>' !!}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('log-latihan.edit', 1) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah"><i class="bi bi-pencil"></i></a>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-body-secondary">Menampilkan 5 dari 20 latihan</small>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><span class="page-link">Sebelumnya</span></li>
            <li class="page-item active"><span class="page-link">1</span></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">Berikutnya</a></li>
        </ul>
    </div>
</div>

<div class="modal fade" id="modalTemplate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Catat dari template</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label for="pilihTemplate" class="form-label">Template</label>
                <select id="pilihTemplate" class="form-select mb-3">
                    <option>Lari pagi + peregangan</option>
                    <option>Latihan kekuatan di rumah</option>
                    <option>Senam akhir pekan</option>
                </select>
                <label for="tanggalTemplate" class="form-label">Tanggal</label>
                <input type="date" id="tanggalTemplate" class="form-control" value="{{ date('Y-m-d') }}">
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