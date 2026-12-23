@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="fit-hero mb-4">
    <div class="row align-items-center g-4">
        <div class="col-12 col-lg-7">
            <p class="mb-1 small text-uppercase fw-semibold">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h1 class="fit-title h2 mb-2">Halo, {{ \Illuminate\Support\Str::of(auth()->user()->nama)->before(' ') }}!</h1>
            <p class="mb-3">Catat latihanmu hari ini dan kejar target minggu ini.</p>
            <a href="{{ route('log-latihan.create') }}" class="btn btn-light fw-semibold">
                <i class="bi bi-plus-lg"></i> Catat latihan
            </a>
        </div>
        <div class="col-12 col-lg-5">
            <a href="{{ route('ringkasan') }}" class="hero-badge d-block text-decoration-none">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold"><i class="bi bi-award"></i> Badge kamu</span>
                    <span class="small">{{ $jumlahBadge }} dari {{ $totalBadge }} diraih</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($badge as $b)
                        <span class="hero-badge-ikon {{ $b['diraih'] ? 'aktif' : '' }}" title="{{ $b['nama'] }}: {{ $b['syarat'] }}">
                            <i class="bi {{ $b['ikon'] }}"></i>
                        </span>
                    @endforeach
                </div>
                <div class="small mt-2">Lihat semua badge <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
    </div>
</section>

<h2 class="h5 fw-bold mb-1">Minggu ini</h2>
<p class="small text-body-secondary mb-3">Selisih dibanding {{ $periodeLalu }}.</p>
<div class="row g-3">
    @foreach ([
        ['Total latihan', $totalLatihan, 'bi-activity', ''],
        ['Durasi (menit)', $totalDurasi, 'bi-stopwatch', ''],
        ['Kalori terbakar', $totalKalori, 'bi-fire', 'accent'],
    ] as $i => [$label, $nilai, $ikon, $warna])
        @php $d = $delta[$i]; @endphp
        <div class="col-12 col-md-4">
            <div class="card h-100 card-hover">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon {{ $warna }}"><i class="bi {{ $ikon }}"></i></span>
                    <div>
                        <div class="text-body-secondary small">{{ $label }}</div>
                        <div class="fs-2 fw-bold lh-1">{{ number_format($nilai, 0, ',', '.') }}</div>
                        <div class="small mt-1 {{ $d['selisih'] > 0 ? 'text-success' : ($d['selisih'] < 0 ? 'text-danger' : 'text-body-secondary') }}">
                            @if ($d['selisih'] > 0)
                                <i class="bi bi-arrow-up-right"></i> +{{ number_format($d['selisih'], 0, ',', '.') }}
                            @elseif ($d['selisih'] < 0)
                                <i class="bi bi-arrow-down-right"></i> {{ number_format($d['selisih'], 0, ',', '.') }}
                            @else
                                <i class="bi bi-dash"></i> Sama
                            @endif
                            @if ($d['persen'] !== null && $d['selisih'] !== 0)
                                ({{ $d['persen'] > 0 ? '+' : '' }}{{ $d['persen'] }}%)
                            @endif
                        </div>
                    </div>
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