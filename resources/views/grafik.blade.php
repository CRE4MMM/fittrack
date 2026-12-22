@extends('layouts.app')
@section('title', 'Grafik')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Grafik</h1>
            <p class="text-body-secondary mb-0">Perkembangan latihan dan tubuhmu</p>
        </div>
    </div>
    <form method="GET" action="{{ route('grafik') }}">
        <select name="minggu" class="form-select w-auto" aria-label="Rentang waktu" onchange="this.form.submit()">
            @foreach ([4, 8, 12] as $n)
                <option value="{{ $n }}" @selected($minggu === $n)>{{ $n }} minggu terakhir</option>
            @endforeach
        </select>
    </form>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Berat badan</h2>
                @if ($dataBerat->isEmpty())
                    <p class="text-body-secondary">Belum ada data pengukuran pada rentang ini.</p>
                @else
                    <div style="height: 280px"><canvas id="grafikBerat"></canvas></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Durasi latihan per minggu</h2>
                <div style="height: 280px"><canvas id="grafikDurasi"></canvas></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const css = getComputedStyle(document.documentElement);
        Chart.defaults.color = css.getPropertyValue('--bs-secondary-color').trim();
        Chart.defaults.borderColor = 'rgba(128, 128, 128, 0.25)';
        Chart.defaults.font.family = "'Plus Jakarta Sans Variable', system-ui, sans-serif";

        const pilihan = { responsive: true, maintainAspectRatio: false };
        const kanvasBerat = document.getElementById('grafikBerat');

        if (kanvasBerat) {
            new Chart(kanvasBerat, {
                type: 'line',
                data: {
                    labels: @json($labelBerat),
                    datasets: [{ label: 'Berat (kg)', data: @json($dataBerat), borderColor: '#0d6efd', backgroundColor: '#0d6efd', tension: 0.3 }],
                },
                options: pilihan,
            });
        }

        new Chart(document.getElementById('grafikDurasi'), {
            type: 'bar',
            data: {
                labels: @json($labelDurasi),
                datasets: [{ label: 'Durasi (menit)', data: @json($dataDurasi), backgroundColor: '#198754' }],
            },
            options: { ...pilihan, scales: { y: { beginAtZero: true } } },
        });
    });
</script>
@endpush