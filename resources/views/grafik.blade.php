@extends('layouts.app')
@section('title', 'Grafik')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3 mb-4">
        <span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Grafik</h1>
            <p class="text-body-secondary mb-0">Perkembangan latihan dan tubuhmu</p>
        </div>
    </div>
    <select class="form-select w-auto" aria-label="Rentang waktu">
        <option>8 minggu terakhir</option>
        <option>4 minggu terakhir</option>
        <option>12 minggu terakhir</option>
    </select>
</div>

@include('partials.prototipe')

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Berat badan</h2>
                <div style="height: 280px"><canvas id="grafikBerat"></canvas></div>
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
        Chart.defaults.color = getComputedStyle(document.body).color;
        Chart.defaults.borderColor = 'rgba(128, 128, 128, 0.25)';

        const pilihan = { responsive: true, maintainAspectRatio: false };

        const css = getComputedStyle(document.documentElement);
        const hijau = css.getPropertyValue('--fit-primary').trim();
        const oranye = '#f97316';
        Chart.defaults.font.family = "'Plus Jakarta Sans Variable', system-ui, sans-serif";
        Chart.defaults.color = css.getPropertyValue('--bs-secondary-color').trim();

        new Chart(document.getElementById('grafikBerat'), {
            type: 'line',
            data: {
                labels: ['31/10', '07/11', '14/11', '21/11', '28/11', '05/12', '12/12', '19/12'],
                datasets: [{ label: 'Berat (kg)', data: [69.0, 68.7, 68.5, 68.2, 68.2, 67.8, 67.0, 66.5], borderColor: '#0d6efd', backgroundColor: '#0d6efd', tension: 0.3 }],
            },
            options: { ...pilihan, scales: { y: { title: { display: true, text: 'kg' } } } },
        });

        new Chart(document.getElementById('grafikDurasi'), {
            type: 'bar',
            data: {
                labels: ['Mgg 1', 'Mgg 2', 'Mgg 3', 'Mgg 4', 'Mgg 5', 'Mgg 6', 'Mgg 7', 'Mgg 8'],
                datasets: [{ label: 'Durasi (menit)', data: [90, 120, 60, 150, 140, 120, 160, 180], backgroundColor: '#198754' }],
            },
            options: { ...pilihan, scales: { y: { beginAtZero: true, title: { display: true, text: 'menit' } } } },
        });
    });
</script>
@endpush
