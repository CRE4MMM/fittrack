@extends('layouts.app')
@section('title', 'Log latihan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-journal-check"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Log latihan</h1>
            <p class="text-body-secondary mb-0">Riwayat latihan dan kalori yang terbakar</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('log-latihan.impor') }}" class="btn btn-outline-secondary"><i class="bi bi-upload"></i> Impor CSV</a>
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalTemplate">
            <i class="bi bi-collection"></i> Catat dari template
        </button>
        <a href="{{ route('log-latihan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat latihan</a>
    </div>
</div>

<form method="GET" action="{{ route('log-latihan.index') }}" class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari latihan atau catatan" aria-label="Cari">
            </div>
            <div class="col-6 col-md-2">
                <select name="kategori" class="form-select" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control" aria-label="Dari tanggal"></div>
            <div class="col-6 col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" aria-label="Sampai tanggal"></div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary flex-grow-1">Terapkan</button>
                <a href="{{ route('log-latihan.index') }}" class="btn btn-outline-secondary" aria-label="Atur ulang"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </div>
</form>

<div id="barMassal" class="d-none mb-3">
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 mb-0 py-2">
        <span><strong id="jumlahDipilih">0</strong> dipilih</span>
        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusMassal" data-action="{{ route('log-latihan.hapus-massal') }}">
            <i class="bi bi-trash"></i> Hapus terpilih
        </button>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 2.5rem"><input type="checkbox" id="pilihSemua" class="form-check-input" aria-label="Pilih semua"></th>
                    <th>Tanggal</th><th>Latihan</th><th>Durasi</th><th>Detail</th>
                    <th>Kalori</th><th>Bukti</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($log as $item)
                    <tr>
                        <td><input type="checkbox" class="form-check-input pilih-baris" value="{{ $item->id }}" aria-label="Pilih baris"></td>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td>
                            {{ $item->latihan->nama_latihan }}
                            <div class="mt-1"><span class="fit-chip">{{ $item->latihan->kategori->nama }}</span></div>
                        </td>
                        <td>{{ $item->durasi }} menit</td>
                        <td>
                            @if ($item->jarak !== null) {{ rtrim(rtrim(number_format($item->jarak, 2, ',', '.'), '0'), ',') }} km @endif
                            @if ($item->repetisi !== null) {{ $item->repetisi }} kali @endif
                            @if ($item->jumlah_set) <div>{{ $item->jumlah_set }} set</div> @endif
                            @if ($item->beban !== null) <div>{{ (float) $item->beban }} kg</div> @endif
                            @if ($item->jarak === null && $item->repetisi === null && ! $item->jumlah_set && $item->beban === null) - @endif
                        </td>
                        <td class="text-nowrap">
                            <i class="bi bi-fire text-accent"></i>
                            <span class="fw-semibold">{{ number_format($item->kalori_terbakar, 0, ',', '.') }}</span>
                            <span class="text-body-secondary small">kkal</span>
                        </td>
                        <td>
                            @if ($item->foto_bukti)
                                <a href="{{ asset('storage/'.$item->foto_bukti) }}" target="_blank" rel="noopener" aria-label="Lihat foto bukti"><i class="bi bi-image text-success"></i></a>
                            @else
                                <span class="text-body-secondary">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('log-latihan.edit', $item) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah"><i class="bi bi-pencil"></i></a>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-action="{{ route('log-latihan.destroy', $item) }}" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="fit-empty">
                                <i class="bi bi-emoji-smile"></i>
                                <p class="mb-2">Belum ada latihan yang cocok.</p>
                                <a href="{{ route('log-latihan.create') }}" class="btn btn-primary btn-sm">Catat latihan pertama</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-body-secondary">Menampilkan {{ $log->firstItem() ?? 0 }} sampai {{ $log->lastItem() ?? 0 }} dari {{ $log->total() }} latihan</small>
        <div class="fit-pagination">{{ $log->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

@php $daftarTemplate = auth()->user()->templateLatihan()->orderBy('nama_template')->get(); @endphp
<div class="modal fade" id="modalTemplate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('template-latihan.catat') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5">Catat dari template</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @if ($daftarTemplate->isEmpty())
                    <p class="mb-0">Belum ada template. <a href="{{ route('template-latihan.create') }}">Buat template</a></p>
                @else
                    <label for="pilihTemplate" class="form-label">Template</label>
                    <select id="pilihTemplate" name="template_id" class="form-select mb-3">
                        @foreach ($daftarTemplate as $t)
                            <option value="{{ $t->id }}">{{ $t->nama_template }}</option>
                        @endforeach
                    </select>
                    <label for="tanggalTemplate" class="form-label">Tanggal</label>
                    <input type="date" id="tanggalTemplate" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" @disabled($daftarTemplate->isEmpty())>Catat</button>
            </div>
        </form>
    </div>
</div>
@endsection