@extends('layouts.app')
@section('title', 'Daftar latihan')

@section('content')
@php
    $katalog = [
        'Kardio' => ['Jalan kaki' => 4, 'Lari' => 10, 'Treadmill' => 8, 'Bersepeda' => 7],
        'Kekuatan' => ['Push up' => 7, 'Sit up' => 6, 'Squat' => 6, 'Angkat beban' => 5],
        'Senam & Fleksibilitas' => ['Senam aerobik' => 6, 'Yoga' => 3, 'Peregangan' => 2],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-list-ul"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Daftar latihan</h1>
            <p class="text-body-secondary mb-0">Katalog latihan dan kalori per menit</p>
        </div>
    </div>
    <input type="search" class="form-control w-auto" placeholder="Cari latihan" aria-label="Cari latihan">
</div>

@include('partials.prototipe')

<div class="row g-3">
    @foreach ($katalog as $kategori => $daftar)
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header fw-semibold">{{ $kategori }}</div>
                <ul class="list-group list-group-flush">
                    @foreach ($daftar as $nama => $kalori)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $nama }}</span>
                            <span class="text-body-secondary">{{ $kalori }} kkal/menit</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection
