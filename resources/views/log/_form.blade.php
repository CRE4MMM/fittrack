@php $log = $log ?? null; @endphp
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ $log ? route('log-latihan.update', $log) : route('log-latihan.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($log) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="latihan" class="form-label">Latihan</label>
                    <select id="latihan" name="latihan_id" class="form-select @error('latihan_id') is-invalid @enderror">
                        @include('partials.opsi-latihan', ['dipilih' => old('latihan_id', $log?->latihan_id ?? request('latihan_id'))])
                    </select>
                    @error('latihan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" max="{{ date('Y-m-d') }}" value="{{ old('tanggal', $log?->tanggal->format('Y-m-d') ?? date('Y-m-d')) }}" class="form-control @error('tanggal') is-invalid @enderror">
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="durasi" class="form-label">Durasi (menit)</label>
                    <input type="number" id="durasi" name="durasi" min="1" value="{{ old('durasi', $log?->durasi) }}" class="form-control @error('durasi') is-invalid @enderror">
                    @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="jarak" class="form-label">Jarak (km)</label>
                    <input type="number" step="0.01" min="0" id="jarak" name="jarak" value="{{ old('jarak', $log?->jarak) }}" class="form-control @error('jarak') is-invalid @enderror">
                    @error('jarak') <div class="invalid-feedback">{{ $message }}</div> @else <div class="form-text">Untuk jalan, lari, dan bersepeda.</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="repetisi" class="form-label">Repetisi (kali)</label>
                    <input type="number" min="0" id="repetisi" name="repetisi" value="{{ old('repetisi', $log?->repetisi) }}" class="form-control @error('repetisi') is-invalid @enderror">
                    @error('repetisi') <div class="invalid-feedback">{{ $message }}</div> @else <div class="form-text">Untuk push up, sit up, dan sejenisnya.</div> @enderror
                </div>
                @foreach (['jumlah_set' => ['Jumlah set', '1'], 'beban' => ['Beban (kg)', '0.5']] as $nama => [$label, $step])
                    <div class="col-md-4">
                        <label for="{{ $nama }}" class="form-label">{{ $label }}</label>
                        <input type="number" id="{{ $nama }}" name="{{ $nama }}" min="0" step="{{ $step }}" value="{{ old($nama, $log?->$nama) }}" class="form-control @error($nama) is-invalid @enderror">
                        @error($nama) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
                <div class="col-md-6">
                    <label for="kalori" class="form-label">Kalori terbakar (kkal)</label>
                    <input type="number" id="kalori" class="form-control" value="{{ $log?->kalori_terbakar }}" readonly>
                    <div class="form-text">Perkiraan dari jenis latihan, berat badan, durasi, dan jarak jika ada. Set dan beban tidak dihitung.</div>
                </div>
                <div class="col-md-6">
                    <label for="foto" class="form-label">Foto bukti</label>
                    <input type="file" id="foto" name="foto_bukti" accept="image/*" class="form-control @error('foto_bukti') is-invalid @enderror">
                    @error('foto_bukti') <div class="invalid-feedback">{{ $message }}</div> @else <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB. Boleh dikosongkan.</div> @enderror
                    @if ($log?->foto_bukti)
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <a href="{{ asset('storage/'.$log->foto_bukti) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/'.$log->foto_bukti) }}" alt="Foto bukti saat ini" class="rounded object-fit-cover" width="72" height="72">
                            </a>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="hapus_foto" name="hapus_foto" value="1">
                                <label class="form-check-label" for="hapus_foto">Hapus foto ini</label>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $log?->catatan) }}</textarea>
                    @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('log-latihan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const isi = ['latihan', 'durasi', 'jarak', 'tanggal'].map(id => document.getElementById(id));
        const kalori = document.getElementById('kalori');

        async function hitung() {
            const [latihan, durasi, jarak, tanggal] = isi.map(el => el.value);
            if (!latihan || !durasi || !tanggal) { kalori.value = ''; return; }

            const q = new URLSearchParams({ latihan_id: latihan, durasi, jarak, tanggal });
            const res = await fetch("{{ route('kalori.hitung') }}?" + q, { headers: { Accept: 'application/json' } });
            kalori.value = res.ok ? (await res.json()).kalori : '';
        }

        isi.forEach(el => el.addEventListener('change', hitung));
        hitung();
    })();

    const pilihan = document.getElementById('latihan');
    function aturKolom() {
        const perlu = (pilihan.selectedOptions[0]?.dataset.isian ?? '').split(' ');

        ['jarak', 'repetisi', 'jumlah_set', 'beban'].forEach(nama => {
            const input = document.getElementById(nama);
            const tampil = perlu.includes(nama);
            input.closest('.col-md-4').classList.toggle('d-none', !tampil);
            if (!tampil) input.value = '';
        });
    }

    pilihan.addEventListener('change', aturKolom);
    aturKolom();
</script>
@endpush
