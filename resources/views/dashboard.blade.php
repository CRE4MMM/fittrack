@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-3">Minggu ini</h1>
<div class="row g-3">
    @foreach (['Total latihan' => $totalLatihan, 'Durasi (menit)' => $totalDurasi, 'Kalori terbakar' => $totalKalori] as $label => $nilai)
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-body-secondary">{{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $nilai }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<h2 class="h5 mt-4 mb-3">Progres target</h2>
@forelse ($daftarTarget as $item)
    <div class="card mb-2">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-1">
                <span class="fw-semibold">{{ $item['label'] }}</span>
                <span class="text-body-secondary">Tenggat {{ $item['tenggat']->format('d/m/Y') }}</span>
            </div>

            <div class="progress my-2" role="progressbar" aria-label="Progres {{ $item['label'] }}" aria-valuenow="{{ $item['persen'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar {{ $item['tercapai'] ? 'bg-success' : '' }}" style="width: {{ $item['persen'] }}%">{{ $item['persen'] }}%</div>
            </div>

            <small class="text-body-secondary">
                @if ($item['sekarang'] === null)
                    Belum ada data pengukuran. Target: {{ $item['target'] }} {{ $item['satuan'] }}
                @else
                    {{ $item['sekarang'] }} dari {{ $item['target'] }} {{ $item['satuan'] }}
                    @if ($item['tercapai']) &middot; <span class="text-success">Tercapai</span> @endif
                @endif
            </small>
        </div>
    </div>
@empty
    <p class="text-body-secondary">Belum ada target aktif.</p>
@endforelse
@endsection
