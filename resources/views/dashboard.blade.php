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
@endsection
