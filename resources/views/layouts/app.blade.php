<!DOCTYPE html>
<html lang="id" data-bs-theme="{{ auth()->user()->tema ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FitTrack') - FitTrack</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $menu = [
        ['dashboard', 'Dashboard', 'dashboard'],
        ['log-latihan.*', 'Log latihan', 'log-latihan.index'],
        ['pengukuran-tubuh.*', 'Pengukuran', 'pengukuran-tubuh.index'],
        ['target.*', 'Target', 'target.index'],
        ['template-latihan.*', 'Template', 'template-latihan.index'],
        ['grafik', 'Grafik', 'grafik'],
    ];
    $lainnya = [
        ['latihan.*', 'Daftar latihan', 'latihan.index'],
        ['ringkasan', 'Streak dan ringkasan', 'ringkasan'],
        ['rekor', 'Rekor pribadi', 'rekor'],
        ['riwayat', 'Unduh riwayat', 'riwayat'],
    ];
@endphp

<nav class="navbar navbar-expand-lg border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}"><i class="bi bi-heart-pulse"></i> FitTrack</a>
        @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    @foreach ($menu as [$pola, $label, $rute])
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs($pola)]) href="{{ route($rute) }}">{{ $label }}</a>
                        </li>
                    @endforeach
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Lainnya</a>
                        <ul class="dropdown-menu">
                            @foreach ($lainnya as [$pola, $label, $rute])
                                <li><a @class(['dropdown-item', 'active' => request()->routeIs($pola)]) href="{{ route($rute) }}">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('profil.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none text-body">
                        @if (auth()->user()->foto_profil)
                            <img src="{{ asset('storage/'.auth()->user()->foto_profil) }}" alt="" class="rounded-circle object-fit-cover" width="28" height="28">
                        @else
                            <i class="bi bi-person-circle fs-5"></i>
                        @endif
                        {{ auth()->user()->nama }}
                    </a>
                    <form method="POST" action="{{ route('tema') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary" aria-label="Ganti tema">
                            <i class="bi {{ auth()->user()->tema === 'dark' ? 'bi-sun' : 'bi-moon' }}"></i>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>

<main class="container pb-5">
    @yield('content')
</main>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Hapus data ini?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Data yang dihapus tidak bisa dikembalikan.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" id="formHapus" action="">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modalHapus');
        const form = document.getElementById('formHapus');

        modal.addEventListener('show.bs.modal', function (e) {
            form.setAttribute('action', e.relatedTarget?.dataset.action ?? '');
        });

        form.addEventListener('submit', function (e) {
            if (! form.getAttribute('action')) {
                e.preventDefault();
                bootstrap.Modal.getInstance(modal).hide();
            }
        });
    });
</script>

@stack('scripts')
@sweetAlert
</body>
</html>
