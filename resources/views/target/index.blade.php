@extends('layouts.app')
@section('title', 'Target')

@section('content')
@php
    $badge = ['berjalan' => ['primary', 'Berjalan'], 'tercapai' => ['success', 'Tercapai'], 'terlewat' => ['secondary', 'Belum tercapai']];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-bullseye"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Target</h1>
            <p class="text-body-secondary mb-0">Tetapkan tujuan dan lihat progresnya</p>
        </div>
    </div>
    <a href="{{ route('target.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah target</a>
</div>

<div class="row g-3">
    @forelse ($daftar as $t)
        @php
            $p = $t->progres();
            $status = $p['tercapai'] ? 'tercapai' : ($t->tenggat->lt(today()) ? 'terlewat' : 'berjalan');
        @endphp
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h2 class="h5 mb-0">{{ $p['label'] }}</h2>
                        <span class="badge text-bg-{{ $badge[$status][0] }}">{{ $badge[$status][1] }}</span>
                    </div>
                    <div class="text-body-secondary small mb-2">Tenggat {{ $p['tenggat']->format('d/m/Y') }}</div>
                    <div class="progress mb-2" role="progressbar" aria-label="Progres {{ $p['label'] }}" aria-valuenow="{{ $p['persen'] }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar {{ $p['tercapai'] ? 'bg-success' : '' }}" style="width: {{ $p['persen'] }}%">{{ $p['persen'] }}%</div>
                    </div>
                    <small class="text-body-secondary">{{ $p['sekarang'] ?? '-' }} dari {{ $p['target'] }} {{ $p['satuan'] }}</small>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('target.edit', $t) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-action="{{ route('target.destroy', $t) }}"><i class="bi bi-trash"></i> Hapus</button>
                </div>
            </div>
        </div>
    @empty
        <p class="text-body-secondary">Belum ada target.</p>
    @endforelse
</div>
@endsection