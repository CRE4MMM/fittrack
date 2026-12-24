@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="auth-shell">
    <div class="auth-grid">

        <section class="fit-hero auth-panel">
            <span class="auth-badge mb-3"><i class="bi bi-stars"></i> Gratis dan siap dipakai</span>
            <h1 class="fit-title display-6 mb-2">Mulai kebiasaan sehatmu hari ini.</h1>
            <p class="mb-4">Buat akun, lalu catat latihan pertamamu. Semua progresmu tersimpan rapi di satu tempat.</p>

            <div class="d-grid gap-3">
                <div class="auth-feature">
                    <span class="ico fw-bold">1</span>
                    <div><strong>Buat akunmu</strong><p>Cukup nama, email, dan kata sandi.</p></div>
                </div>
                <div class="auth-feature">
                    <span class="ico fw-bold">2</span>
                    <div><strong>Catat latihan pertama</strong><p>Pilih jenis latihan, isi durasinya, kalori dihitung otomatis.</p></div>
                </div>
                <div class="auth-feature">
                    <span class="ico fw-bold">3</span>
                    <div><strong>Tetapkan target</strong><p>Tentukan tujuan dan pantau progresnya dari dashboard.</p></div>
                </div>
            </div>

            <p class="small mt-4 mb-0">Mendukung SDG 3: kehidupan sehat dan sejahtera.</p>
        </section>

        <section class="auth-form">
            <div class="card h-100">
                <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-center">
                    <h2 class="fit-title h3 mb-1">Buat akun baru</h2>
                    <p class="text-body-secondary mb-4">Isi data di bawah untuk mulai memakai FitTrack.</p>

                    <form method="POST" action="{{ route('register') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name" autofocus
                                   class="form-control @error('nama') is-invalid @enderror">
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Kata sandi</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" autocomplete="new-password"
                                       class="form-control @error('password') is-invalid @enderror">
                                <button type="button" id="tampilkanSandi" class="btn btn-outline-secondary" aria-label="Tampilkan kata sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
                        </div>

                        <button class="btn btn-primary btn-lg w-100">Daftar</button>
                    </form>

                    @include('auth.tombol-sosial')

                    <p class="text-center text-body-secondary mt-4 mb-0">
                        Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a>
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

        tombol.addEventListener('click', function () {
            const tampil = kolom.type === 'password';
            kolom.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            tombol.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    })();
</script>
@endpush