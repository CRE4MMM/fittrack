<!DOCTYPE html>
<html lang="id" data-bs-theme="{{ auth()->user()->tema ?? 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FitTrack') - FitTrack</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.tema')
    <style>
        th:has(#pilihSemua), td:has(.pilih-baris) { width: 1px !important; padding: 0 !important; }
        #pilihSemua, .pilih-baris, .form-check:has(#pilihSemua) { display: none !important; }
        body.mode-hapus { padding-bottom: 7rem; }
        body.mode-hapus #barMassal { display: block !important; position: fixed; left: 50%; transform: translateX(-50%); bottom: 1rem; width: min(92%, 36rem); z-index: 1030; }
        body.mode-hapus tbody tr, body.mode-hapus .card:has(.pilih-baris) { cursor: pointer; }
        .baris-dipilih, .baris-dipilih > td { background-color: var(--bs-warning-bg-subtle) !important; }
    </style>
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

@if (view()->exists('partials.sidebar'))
    @include('partials.sidebar')
@else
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
@endif

<main class="container pb-5">
    @yield('content')
</main>

<footer class="container text-center text-body-secondary small pb-4">
    FitTrack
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

<div class="modal fade" id="modalHapusMassal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h5">Hapus data terpilih?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body"><strong id="jumlahMassal">0</strong> data akan dihapus dan tidak bisa dikembalikan.</div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" id="formHapusMassal" action="">
                    @csrf
                    @method('DELETE')
                    <div id="isiIdMassal"></div>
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

    // Hapus massal
    document.addEventListener('DOMContentLoaded', function () {
        const bar = document.getElementById('barMassal');
        const modal = document.getElementById('modalHapusMassal');
        const form = document.getElementById('formHapusMassal');
        const isi = document.getElementById('isiIdMassal');

        const kotak = () => Array.from(document.querySelectorAll('input.pilih-baris'));
        const terpilih = () => kotak().filter(c => c.checked);
        const wadah = el => el.closest('tbody tr, .row .card');

        function segarkan() {
            if (!bar) return;
            kotak().forEach(c => wadah(c)?.classList.toggle('baris-dipilih', c.checked));
            document.getElementById('jumlahDipilih').textContent = terpilih().length;
            bar.querySelector('[data-bs-target="#modalHapusMassal"]').disabled = terpilih().length === 0;
        }

        window.segarkanPilihan = segarkan;
        if (!bar) return;

        function pilih(nilai) {
            kotak().forEach(c => c.checked = nilai);
            segarkan();
        }

        function buatTombol(teks, kelas, aksi) {
            const t = document.createElement('button');
            t.type = 'button';
            t.className = 'btn ' + kelas;
            t.textContent = teks;
            t.addEventListener('click', aksi);
            return t;
        }

        // Tombol "Hapus massal" di sebelah tombol utama halaman
        const buka = buatTombol('Hapus massal', 'btn-outline-danger', function () {
            document.body.classList.add('mode-hapus');
            buka.hidden = true;
            segarkan();
        });

        const utama = document.querySelector('main a.btn-primary');
        let grup = utama.parentElement;

        if (grup.classList.contains('justify-content-between')) {
            grup = document.createElement('div');
            grup.className = 'd-flex flex-wrap gap-2';
            utama.before(grup);
            grup.append(utama);
        }

        grup.prepend(buka);

        // Tombol di bilah bawah
        const tombolHapus = bar.querySelector('[data-bs-target="#modalHapusMassal"]');
        tombolHapus.before(
            buatTombol('Pilih semua', 'btn-sm btn-outline-secondary ms-auto', () => pilih(true)),
            buatTombol('Batal', 'btn-sm btn-outline-secondary', function () {
                pilih(false);
                document.body.classList.remove('mode-hapus');
                buka.hidden = false;
            })
        );

        document.addEventListener('click', function (e) {
            if (!document.body.classList.contains('mode-hapus')) return;
            if (e.target.closest('a, button, input, label, img, #barMassal')) return;
            const c = wadah(e.target)?.querySelector('input.pilih-baris');
            if (c) {
                c.checked = !c.checked;
                segarkan();
            }
        });

        modal.addEventListener('show.bs.modal', function () {
            form.setAttribute('action', tombolHapus.dataset.action);
            document.getElementById('jumlahMassal').textContent = terpilih().length;
            isi.innerHTML = '';

            terpilih().forEach(function (c) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = c.value;
                isi.appendChild(input);
            });
        });
    });
</script>

@stack('scripts')
@sweetAlert
</body>
</html>