@extends('layouts.app')
@section('title', 'Unduh riwayat')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <span class="stat-icon"><i class="bi bi-download"></i></span>
    <div>
        <h1 class="fit-title h3 mb-0">Unduh riwayat</h1>
        <p class="text-body-secondary mb-0">Ekspor riwayat latihan ke PDF atau Excel</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="GET" action="{{ route('riwayat.unduh') }}">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="dari" class="form-label">Dari tanggal</label>
                    <input type="date" id="dari" name="dari" class="form-control" value="{{ old('dari') }}">
                    <div class="form-text">Kosongkan untuk mengambil dari awal.</div>
                </div>
                <div class="col-md-6">
                    <label for="sampai" class="form-label">Sampai tanggal</label>
                    <input type="date" id="sampai" name="sampai" class="form-control" value="{{ old('sampai', date('Y-m-d')) }}">
                </div>
                <div class="col-12">
                    <div class="form-label">Data yang disertakan</div>
                    @foreach (['log' => 'Log latihan', 'ukur' => 'Pengukuran tubuh', 'target' => 'Target'] as $nilai => $label)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="data[]" value="{{ $nilai }}" id="data-{{ $nilai }}" checked>
                            <label class="form-check-label" for="data-{{ $nilai }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button name="format" value="pdf" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</button>
                <button name="format" value="xlsx" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Unduh Excel</button>
            </div>
        </form>
    </div>
</div>
@endsection