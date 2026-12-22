@extends('layouts.app')
@section('title', 'Template latihan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <span class="stat-icon"><i class="bi bi-collection"></i></span>
        <div>
            <h1 class="fit-title h3 mb-0">Template latihan</h1>
            <p class="text-body-secondary mb-0">Susunan latihan yang bisa dipakai ulang</p>
        </div>
    </div>
    <a href="{{ route('template-latihan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat template</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row g-3">
    @forelse ($daftar as $t)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">{{ $t->nama_template }}</h2>
                    <p class="text-body-secondary small">{{ $t->deskripsi }}</p>
                    <ul class="mb-0 ps-3">
                        @foreach ($t->item as $i)
                            <li>
                                {{ $i->latihan->nama_latihan }} {{ $i->durasi_default }} menit
                                @if ($i->jarak_default) ({{ (float) $i->jarak_default }} km) @endif
                                @if ($i->repetisi_default) ({{ $i->repetisi_default }} kali) @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalCatat" data-template="{{ $t->id }}"><i class="bi bi-collection"></i> Catat dari template</button>
                    <a href="{{ route('template-latihan.edit', $t->id) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-action="{{ route('template-latihan.destroy', $t->id) }}" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
    @empty
        <p class="text-body-secondary">Belum ada template.</p>
    @endforelse
</div>

<div class="modal fade" id="modalCatat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('template-latihan.catat') }}" class="modal-content">
            @csrf
            <input type="hidden" name="template_id" id="templateDipilih">
            <div class="modal-header">
                <h2 class="modal-title h5">Catat dari template</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label for="tanggalCatat" class="form-label">Tanggal</label>
                <input type="date" id="tanggalCatat" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                <div class="form-text">Setiap latihan di dalam template dicatat sebagai satu baris log.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Catat</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('modalCatat').addEventListener('show.bs.modal', function (e) {
        document.getElementById('templateDipilih').value = e.relatedTarget.dataset.template;
    });
</script>
@endpush