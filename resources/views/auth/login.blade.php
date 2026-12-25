@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="auth-shell">
    <div class="auth-grid">

        <section class="fit-hero auth-panel">
            <span class="auth-badge mb-3"><i class="bi bi-globe-asia-australia"></i> Mendukung SDG 3: kehidupan sehat dan sejahtera</span>
            <h1 class="fit-title display-6 mb-2">Latihan tercatat, progres terlihat.</h1>
            <p class="mb-4">FitTrack membantumu mencatat latihan, menetapkan target, dan memantau perkembangan tubuh dalam satu tempat.</p>

            <div class="d-grid gap-3">
                <div class="auth-feature">
                    <span class="ico"><i class="bi bi-journal-check"></i></span>
                    <div><strong>Catat latihan dan kalori</strong><p>Simpan tiap sesi lengkap dengan durasi, jarak, dan foto bukti.</p></div>
                </div>
                <div class="auth-feature">
                    <span class="ico"><i class="bi bi-bullseye"></i></span>
                    <div><strong>Target dan progres</strong><p>Tetapkan tujuan dan lihat seberapa dekat kamu mencapainya.</p></div>
                </div>
                <div class="auth-feature">
                    <span class="ico"><i class="bi bi-graph-up-arrow"></i></span>
                    <div><strong>Grafik dan streak</strong><p>Pantau perkembangan dan jaga konsistensi tiap minggu.</p></div>
                </div>
                <div class="auth-feature">
                    <span class="ico"><i class="bi bi-trophy"></i></span>
                    <div><strong>Rekor pribadi</strong><p>Rayakan pencapaian terbaik dan unduh riwayatmu kapan saja.</p></div>
                </div>
            </div>

            <p class="small mt-4 mb-0">Dibuat sebagai proyek UAS Pengembangan Aplikasi Web, Telkom University Surabaya.</p>
        </section>

        <section class="auth-form">
            <div class="card h-100">
                <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-center">
                    <h2 class="fit-title h3 mb-1">Selamat datang kembali</h2>
                    <p class="text-body-secondary mb-4">Masuk untuk melanjutkan latihanmu.</p>

                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus
                                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Kata sandi</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" autocomplete="current-password"
                                       class="form-control @error('password') is-invalid @enderror">
                                <button type="button" id="tampilkanSandi" class="btn btn-outline-secondary" aria-label="Tampilkan kata sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" id="ingat" name="ingat" value="1" class="form-check-input" @checked(old('ingat'))>
                            <label for="ingat" class="form-check-label">Tetap masuk selama 30 hari</label>
                        </div>

                        <button class="btn btn-primary btn-lg w-100">Masuk</button>
                    </form>

                    @include('auth.tombol-sosial')

                    <p class="text-center text-body-secondary mt-4 mb-0">
                        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tombol = document.getElementById('tampilkanSandi');
        const kolom = document.getElementById('password');

        // Tombol Google dan GitHub ikut membawa pilihan "Tetap masuk"
        document.querySelectorAll('[data-sosial]').forEach(function (link) {
            link.addEventListener('click', function () {
                const url = new URL(link.href);
                url.searchParams.set('ingat', document.getElementById('ingat').checked ? '1' : '0');
                link.href = url.toString();
            });
        });

        tombol.addEventListener('click', function () {
            const tampil = kolom.type === 'password';
            kolom.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            tombol.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    })();
</script>
@endpush