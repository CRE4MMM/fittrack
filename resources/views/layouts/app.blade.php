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
        ['dashboard', 'Dashboard', 'dashboard', 'bi-speedometer2'],
        ['log-latihan.*', 'Log latihan', 'log-latihan.index', 'bi-journal-check'],
        ['pengukuran-tubuh.*', 'Pengukuran', 'pengukuran-tubuh.index', 'bi-rulers'],
        ['target.*', 'Target', 'target.index', 'bi-bullseye'],
        ['template-latihan.*', 'Template', 'template-latihan.index', 'bi-collection'],
        ['grafik', 'Grafik', 'grafik', 'bi-graph-up-arrow'],
    ];
    $lainnya = [
        ['latihan.*', 'Daftar latihan', 'latihan.index', 'bi-list-ul'],
        ['ringkasan', 'Streak dan ringkasan', 'ringkasan', 'bi-fire'],
        ['rekor', 'Rekor pribadi', 'rekor', 'bi-trophy'],
        ['riwayat', 'Unduh riwayat', 'riwayat', 'bi-download'],
    ];
@endphp

<nav class="navbar navbar-expand-xl fit-navbar sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand fit-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <span class="fit-brand-mark"><i class="bi bi-heart-pulse-fill"></i></span> FitTrack
        </a>
        @auth
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto gap-xl-1 py-2 py-xl-0">
                    @foreach ($menu as [$pola, $label, $rute, $ikon])
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs($pola)]) href="{{ route($rute) }}">
                                <i class="bi {{ $ikon }} me-1"></i>{{ $label }}
                            </a>
                        </li>
                    @endforeach
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-grid me-1"></i>Lainnya
                        </a>
                        <ul class="dropdown-menu">
                            @foreach ($lainnya as [$pola, $label, $rute, $ikon])
                                <li>
                                    <a @class(['dropdown-item', 'active' => request()->routeIs($pola)]) href="{{ route($rute) }}">
                                        <i class="bi {{ $ikon }} me-2"></i>{{ $label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2 pb-2 pb-xl-0">
                    <a href="{{ route('profil.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none text-body fw-semibold text-nowrap me-1">
                        @if (auth()->user()->foto_profil)
                            <img src="{{ asset('storage/'.auth()->user()->foto_profil) }}" alt="" class="rounded-circle object-fit-cover" width="32" height="32">
                        @else
                            <i class="bi bi-person-circle fs-4"></i>
                        @endif
                        {{ \Illuminate\Support\Str::of(auth()->user()->nama)->before(' ') }}
                    </a>
                    <form method="POST" action="{{ route('tema') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary" aria-label="Ganti tema">
                            <i class="bi {{ auth()->user()->tema === 'dark' ? 'bi-sun' : 'bi-moon-stars' }}"></i>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>

<main class="container pb-5">
    @yield('content')
</main>

<footer class="container text-center text-body-secondary small pb-4">
    FitTrack &middot; mendukung SDG 3: kehidupan sehat dan sejahtera
</footer>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h5">Hapus data ini?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Data yang dihapus tidak bisa dikembalikan.</div>
            <div class="modal-footer border-0 pt-0">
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
