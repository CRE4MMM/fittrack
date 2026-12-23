<?php
// Jalankan sekali di folder fittrack:  php pasang-redesign.php

function ubah($file, $pola, $ganti) {
    $hasil = preg_replace_callback($pola, fn () => $ganti, file_get_contents($file), 1, $n);
    if (! $n) exit("GAGAL: bagian yang dicari tidak ada di $file\n");
    return [$file, $hasil];
}

if (str_contains(@file_get_contents('resources/css/app.css') ?: exit("Jalankan di folder fittrack.\n"), 'Redesign v2')) {
    exit("Redesign sudah terpasang.\n");
}

$sidebar = <<<'BLADE'
@auth
<header class="fit-top sticky-top d-flex align-items-center gap-2 px-3 mb-4">
    <button class="btn btn-sm btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu"><i class="bi bi-list"></i></button>
    <strong class="me-auto">@yield('title', 'FitTrack')</strong>
    <form method="POST" action="{{ route('tema') }}">@csrf
        <button class="btn btn-sm btn-outline-secondary" aria-label="Ganti tema"><i class="bi {{ auth()->user()->tema === 'dark' ? 'bi-sun' : 'bi-moon-stars' }}"></i></button>
    </form>
    <a href="{{ route('profil.edit') }}" class="btn btn-sm btn-outline-secondary text-nowrap"><i class="bi bi-person-circle"></i> {{ \Illuminate\Support\Str::of(auth()->user()->nama)->before(' ') }}</a>
</header>
<aside class="offcanvas-lg offcanvas-start fit-side" id="sidebar" tabindex="-1">
    <div class="d-flex justify-content-between align-items-center p-3">
        <a class="fit-brand text-decoration-none text-body fs-5" href="{{ route('dashboard') }}"><i class="bi bi-lightning-charge-fill text-primary"></i> FitTrack</a>
        <button class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
    </div>
    <nav class="nav flex-column gap-1 px-3">
        @foreach (array_merge($menu, $lainnya) as [$pola, $label, $rute, $ikon])
            <a @class(['nav-link', 'active' => request()->routeIs($pola)]) href="{{ route($rute) }}"><i class="bi {{ $ikon }} me-2"></i>{{ $label }}</a>
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="mt-auto p-3">@csrf
        <button class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
    </form>
</aside>
@else
<header class="container d-flex align-items-center py-3">
    <a class="fit-brand text-decoration-none text-body fs-5 me-auto" href="{{ url('/') }}"><i class="bi bi-lightning-charge-fill text-primary"></i> FitTrack</a>
    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary me-2">Masuk</a>
    <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Daftar</a>
</header>
@endauth
BLADE;

$landing = <<<'BLADE'
@extends('layouts.app')
@section('title', 'Catat latihanmu')

@section('content')
<section class="row align-items-center g-4 py-5">
    <div class="col-lg-7">
        <h1 class="display-5 fw-bold">Perjalanan fitness Anda, terukur dengan <span class="text-primary">FitTrack</span>.</h1>
        <p class="lead text-body-secondary">Catat latihan, pantau berat badan, dan lihat perkembanganmu di satu tempat.</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-primary btn-lg me-2">{{ auth()->check() ? 'Buka dashboard' : 'Mulai sekarang' }}</a>
        <a href="#fitur" class="btn btn-outline-secondary btn-lg">Jelajahi fitur</a>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body p-4">
            <div class="d-flex justify-content-between mb-3"><strong>Ringkasan minggu ini</strong><span class="badge text-bg-secondary">Contoh</span></div>
            <div class="fit-bars">
                @foreach (['Sen' => 35, 'Sel' => 70, 'Rab' => 0, 'Kam' => 50, 'Jum' => 85, 'Sab' => 40, 'Min' => 60] as $hari => $tinggi)
                    <div><span style="height: {{ $tinggi }}%"></span><small>{{ $hari }}</small></div>
                @endforeach
            </div>
        </div></div>
    </div>
</section>

<section id="fitur" class="row g-3 py-4">
    @foreach ([
        ['bi-journal-check', 'Log latihan', 'Catat durasi, jarak, set, dan kalori.'],
        ['bi-rulers', 'Pengukuran tubuh', 'Pantau berat, lingkar pinggang, dan BMI.'],
        ['bi-bullseye', 'Target', 'Tetapkan tujuan dan lihat progresnya.'],
        ['bi-graph-up-arrow', 'Grafik', 'Lihat perkembangan per minggu.'],
        ['bi-collection', 'Template', 'Pakai ulang susunan latihanmu.'],
        ['bi-fire', 'Streak dan rekor', 'Jaga konsistensi dan kejar rekor pribadi.'],
    ] as [$ikon, $judul, $isi])
        <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body">
            <i class="bi {{ $ikon }} fs-3 text-primary"></i>
            <h2 class="h5 mt-2">{{ $judul }}</h2>
            <p class="text-body-secondary mb-0">{{ $isi }}</p>
        </div></div></div>
    @endforeach
</section>

<section class="py-5 text-center">
    <h2 class="h3 mb-4">Cara kerjanya</h2>
    <div class="row g-3">
        @foreach (['Buat akun', 'Catat aktivitas', 'Pantau perkembangan'] as $i => $langkah)
            <div class="col-md-4"><div class="display-6 text-primary">{{ $i + 1 }}</div><strong>{{ $langkah }}</strong></div>
        @endforeach
    </div>
</section>
@endsection
BLADE;

$css = <<<'CSS'

/* ===== Redesign v2 ===== */
:root { --fit-primary: #3f6212; --fit-primary-rgb: 63, 98, 18; --fit-primary-dark: #365314; --fit-on-primary: #fff; --fit-bg: #f5f7f2; --fit-shadow: none; --fit-radius: .875rem; }
[data-bs-theme='dark'] { --fit-primary: #b7f56a; --fit-primary-rgb: 183, 245, 106; --fit-primary-dark: #d2fa9f; --fit-on-primary: #101310; --fit-bg: #101310; --fit-surface: #202620; --fit-border: rgba(255,255,255,.08); --fit-shadow: none; --bs-body-color: #f5f7f2; --bs-secondary-color: #a0a89f; --bs-card-bg: #202620; }
body { background-image: none; }
.fit-hero { background: var(--fit-surface); color: var(--bs-body-color); border: 1px solid var(--fit-border); }
.fit-hero::after { display: none; }
.fit-top { min-height: 3.5rem; background: var(--fit-bg); border-bottom: 1px solid var(--fit-border); }
.fit-side .nav-link { color: var(--bs-secondary-color); border-radius: .625rem; font-weight: 600; }
.fit-side .nav-link:hover { color: var(--fit-primary); }
.fit-side .nav-link.active { background: var(--fit-primary); color: var(--fit-on-primary); }
.fit-bars { display: flex; gap: .5rem; height: 10rem; }
.fit-bars div { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; }
.fit-bars span { width: 100%; background: var(--fit-primary); border-radius: .25rem; }
@media (min-width: 992px) {
    body:has(#sidebar) { padding-left: 15rem; }
    .fit-side { position: fixed; inset: 0 auto 0 0; width: 15rem; display: flex; flex-direction: column; overflow-y: auto; background: var(--fit-surface); border-right: 1px solid var(--fit-border); }
}
CSS;

// Semua bagian dicek dulu, baru ditulis
$layout = ubah('resources/views/layouts/app.blade.php', '~<nav class="navbar.*?</nav>~s', "@include('partials.sidebar')");
$route = ubah('routes/web.php', "~Route::redirect\('/', '/dashboard'\);~", "Route::view('/', 'landing')->name('home');");

file_put_contents(...$layout);
file_put_contents(...$route);
file_put_contents('resources/views/partials/sidebar.blade.php', $sidebar . "\n");
file_put_contents('resources/views/landing.blade.php', $landing . "\n");
file_put_contents('resources/css/app.css', $css . "\n", FILE_APPEND);

echo "Selesai. Lanjutkan: npm run build\n";
