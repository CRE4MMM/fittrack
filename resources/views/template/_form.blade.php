@php
    $d = $d ?? [];
    $daftarItem = $d['item'] ?? [null];
@endphp
<div class="card">
    <div class="card-body">
        <form method="POST" action="#" onsubmit="event.preventDefault()">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama template</label>
                    <input type="text" id="nama" name="nama_template" class="form-control" value="{{ $d['nama'] ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <input type="text" id="deskripsi" name="deskripsi" class="form-control" value="{{ $d['deskripsi'] ?? '' }}">
                </div>
            </div>

            <h2 class="h5 mt-4">Latihan di dalam template</h2>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Latihan</th><th>Durasi default</th><th>Jarak default</th><th>Repetisi default</th><th></th></tr>
                    </thead>
                    <tbody id="daftarItem">
                        @foreach ($daftarItem as $item)
                            @include('template._baris', ['baris' => $item])
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="button" id="tambahItem" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg"></i> Tambah latihan</button>

            <template id="barisItem">
                @include('template._baris', ['baris' => null])
            </template>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('template-latihan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('tambahItem').addEventListener('click', function () {
        document.getElementById('daftarItem').append(document.getElementById('barisItem').content.cloneNode(true));
    });
    document.getElementById('daftarItem').addEventListener('click', function (e) {
        const tombol = e.target.closest('.hapus-baris');
        if (tombol) tombol.closest('tr').remove();
    });
</script>
@endpush
