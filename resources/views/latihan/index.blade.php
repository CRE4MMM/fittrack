@extends('layouts.app')
@section('title', 'Daftar latihan')

@section('content')
@php
    $labelIsian = ['jarak' => 'Jarak', 'repetisi' => 'Repetisi', 'jumlah_set' => 'Set', 'beban' => 'Beban'];
@endphp

<div class="d-flex align-items-center gap-3 mb-3">
    <span class="stat-icon"><i class="bi bi-list-ul"></i></span>
    <div>
        <h1 class="fit-title h3 mb-0">Daftar latihan</h1>
        <p class="text-body-secondary mb-0">Pilih latihan dan lihat perkiraan kalorinya sebelum mencatat</p>
    </div>
</div>

<div class="alert alert-info">
    <strong>Cara pakai:</strong> cari atau saring latihan, klik judul kolom untuk mengurutkan, lalu tekan <strong>Catat</strong> untuk memasukkannya ke log.
    <div class="mt-1">
        Dihitung untuk berat {{ $berat }} kg
        @if ($asumsi)
            (asumsi). <a href="{{ route('pengukuran-tubuh.create') }}">Isi berat badanmu</a> agar lebih sesuai.
        @else
            (pengukuran terakhirmu).
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-12 col-md-4">
                <select id="filterKategori" class="form-select" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $nama)
                        <option value="{{ $nama }}">{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelLatihan" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>Latihan</th><th>Kategori</th><th>Isian</th><th>Kalori / 30 menit</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latihan as $l)
                        <tr>
                            <td class="fw-semibold">{{ $l['nama'] }}</td>
                            <td data-search="{{ $l['kategori'] }}"><span class="fit-chip">{{ $l['kategori'] }}</span></td>
                            <td class="text-body-secondary">
                                {{ collect($l['isian'])->map(fn ($k) => $labelIsian[$k])->implode(', ') ?: 'Hanya durasi' }}
                            </td>
                            <td data-order="{{ $l['kalori'] }}">
                                <i class="bi bi-fire text-accent"></i>
                                <span class="fw-semibold">{{ $l['kalori'] }}</span>
                                <span class="text-body-secondary small">kkal</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('log-latihan.create', ['latihan_id' => $l['id']]) }}" class="btn btn-sm btn-outline-primary">Catat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<p class="small text-body-secondary mt-3">
    Kalori = MET &times; berat (kg) &times; durasi (jam). Sumber MET:
    <a href="https://pacompendium.com" target="_blank" rel="noopener">2024 Adult Compendium of Physical Activities</a>.
    Angka ini perkiraan, bukan pengukuran medis.
</p>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabel = new DataTable('#tabelLatihan', {
            order: [[0, 'asc']],
            pageLength: 10,
            columnDefs: [{ targets: 4, orderable: false, searchable: false }],
            language: {
                search: 'Cari:',
                lengthMenu: '_MENU_ data per halaman',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ latihan',
                infoEmpty: 'Tidak ada latihan',
                infoFiltered: '(disaring dari _MAX_ latihan)',
                zeroRecords: 'Latihan tidak ditemukan',
                emptyTable: 'Belum ada latihan',
            },
        });

        document.getElementById('filterKategori').addEventListener('change', function () {
            tabel.column(1).search(this.value).draw();
        });
    });
</script>
@endpush