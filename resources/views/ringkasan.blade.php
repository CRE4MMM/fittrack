@extends('layouts.app')
@section('title', 'Streak dan ringkasan')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <span class="stat-icon accent"><i class="bi bi-fire"></i></span>
    <div>
        <h1 class="fit-title h3 mb-0">Streak dan ringkasan</h1>
        <p class="text-body-secondary mb-0">Konsistensi latihanmu</p>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-body-secondary">Streak saat ini</div>
                <div class="display-5 fw-bold"><i class="bi bi-fire text-warning"></i> {{ $streak }} hari</div>
                <small class="text-body-secondary">Hari berturut-turut, dihitung sampai hari ini atau kemarin.</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-body-secondary">Streak terpanjang</div>
                <div class="display-5 fw-bold"><i class="bi bi-trophy text-warning"></i> {{ $terpanjang }} hari</div>
                <small class="text-body-secondary">
                    {{ $akhirTerpanjang ? 'Berakhir pada ' . $akhirTerpanjang->format('d/m/Y') . '.' : 'Belum ada latihan.' }}
                </small>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h2 class="h5 mb-3">Minggu ini</h2>
        <div class="row row-cols-7 g-2 text-center">
            @foreach ($minggu as $hari => $olahraga)
                <div class="col">
                    <div class="small text-body-secondary">{{ $hari }}</div>
                    @if ($olahraga === true)
                        <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                    @elseif ($olahraga === false)
                        <i class="bi bi-circle fs-3 text-body-secondary"></i>
                    @else
                        <i class="bi bi-dash-circle fs-3 text-body-secondary"></i>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body pb-0"><h2 class="h5">Minggu ini dibanding minggu lalu</h2></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Ukuran</th><th>Minggu ini</th><th>Minggu lalu</th><th>Selisih</th></tr></thead>
            <tbody>
                @foreach ($banding as [$label, $ini, $lalu, $selisih])
                    <tr>
                        <td>{{ $label }}</td>
                        <td class="fw-semibold">{{ $ini }}</td>
                        <td>{{ $lalu }}</td>
                        <td>
                            <span class="badge text-bg-{{ $selisih > 0 ? 'success' : ($selisih < 0 ? 'danger' : 'secondary') }}">
                                {{ $selisih > 0 ? '+' : '' }}{{ $selisih }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection