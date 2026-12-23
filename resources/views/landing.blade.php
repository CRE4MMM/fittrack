<!DOCTYPE html>
<html lang="id" data-bs-theme="{{ auth()->user()->tema ?? 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitTrack - Perjalanan fitness yang terukur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        body.lp { background: #101310; color: #f5f7f2; }
        .lp .lime { color: #b7f56a; }
        .lp .redup { color: #a0a89f; }
        .lp section { scroll-margin-top: 5rem; }
        .lp-nav { background: #101310; border-bottom: 1px solid rgba(255,255,255,.08); }
        .lp-nav a { color: #f5f7f2; text-decoration: none; }
        .lp .btn-lime, .lp-nav .btn-lime { background: #b7f56a; color: #101310; font-weight: 700; border-radius: 999px; border: 0; }
        .lp .btn-lime:hover { background: #d2fa9f; }
        .lp .btn-garis { border: 1px solid rgba(255,255,255,.2); color: #f5f7f2; border-radius: 999px; }
        .lp .btn-garis:hover { border-color: #b7f56a; color: #b7f56a; }
        .lp-hero { background: radial-gradient(40rem 26rem at 80% 40%, rgba(183,245,106,.14), transparent 70%); }
        .lp-kotak { background: #181d19; border: 1px solid rgba(255,255,255,.08); border-radius: 1rem; }
        .lp-preview { transform: perspective(70rem) rotateY(-12deg) rotateX(4deg); box-shadow: 0 2rem 4rem rgba(0,0,0,.5); }
        .lp-batang { display: flex; align-items: flex-end; gap: .5rem; height: 9rem; }
        .lp-batang div { flex: 1; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; text-align: center; }
        .lp-batang span { background: #b7f56a; border-radius: .25rem .25rem 0 0; }
        .lp-cincin { width: 6rem; height: 6rem; border-radius: 50%; background: conic-gradient(#b7f56a 75%, rgba(255,255,255,.1) 0); display: grid; place-items: center; }
        .lp-cincin b { width: 4.75rem; height: 4.75rem; border-radius: 50%; background: #181d19; display: grid; place-items: center; }
        .lp-ikon { width: 3rem; height: 3rem; border-radius: .75rem; display: inline-grid; place-items: center; background: rgba(183,245,106,.12); color: #b7f56a; font-size: 1.4rem; }
        @media (max-width: 991px) { .lp-preview { transform: none; } }
    </style>
    @include('partials.tema')
</head>
<body class="lp">

<header class="lp-nav sticky-top py-3">
    <div class="container d-flex align-items-center gap-2">
        <a class="fs-5 fw-bold me-auto" href="{{ route('home') }}"><i class="bi bi-lightning-charge-fill lime"></i> FitTrack</a>
        <nav class="d-none d-md-flex gap-4 me-auto">
            <a href="#fitur">Fitur</a>
            <a href="#cara">Cara kerja</a>
            <a href="#tentang">Tentang</a>
        </nav>
        @auth
            <form method="POST" action="{{ route('tema') }}">
                @csrf
                <button class="btn btn-sm btn-garis" aria-label="Ganti tema">
                    <i class="bi {{ auth()->user()->tema === 'dark' ? 'bi-sun' : 'bi-moon-stars' }}"></i>
                </button>
            </form>
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-lime px-3">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-garis px-3">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-lime px-3">Daftar</a>
        @endauth
    </div>
</header>

<main>
    <section class="lp-hero py-5">
        <div class="container row mx-auto align-items-center g-5 py-lg-4">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold">Perjalanan fitness Anda, terukur dengan <span class="lime">FitTrack</span>.</h1>
                <p class="lead redup my-4">Catat aktivitas olahraga, pantau perkembangan tubuh, dan bangun kebiasaan sehat.</p>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-lime btn-lg px-4 me-2">Mulai sekarang <i class="bi bi-arrow-right"></i></a>
                <a href="#fitur" class="btn btn-garis btn-lg px-4">Jelajahi fitur</a>
            </div>
            <div class="col-lg-6">
                <div class="lp-kotak lp-preview p-4">
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Ringkasan aktivitas</strong>
                        <span class="redup small">Data contoh</span>
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="lp-batang flex-grow-1">
                            @foreach (['Sen' => 30, 'Sel' => 55, 'Rab' => 42, 'Kam' => 68, 'Jum' => 50, 'Sab' => 75, 'Min' => 85] as $hari => $tinggi)
                                <div><span style="height: {{ $tinggi }}%"></span><small class="redup">{{ $hari }}</small></div>
                            @endforeach
                        </div>
                        <div class="text-center">
                            <div class="lp-cincin"><b>75%</b></div>
                            <small class="redup">Target mingguan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="container py-4">
        <div class="lp-kotak row g-0 p-3 text-center">
            @foreach ([
                ['bi-journal-check', 'Log latihan', 'Catat durasi, jarak, dan kalori.'],
                ['bi-rulers', 'Pengukuran', 'Pantau berat badan dan BMI.'],
                ['bi-bullseye', 'Target', 'Tetapkan tujuan, lihat progres.'],
                ['bi-graph-up-arrow', 'Grafik', 'Pahami perkembanganmu.'],
                ['bi-collection', 'Template', 'Simpan rutinitas latihan.'],
                ['bi-fire', 'Streak', 'Lihat konsistensi dan rekor.'],
            ] as [$ikon, $judul, $isi])
                <div class="col-6 col-md-4 col-xl-2 p-3">
                    <span class="lp-ikon"><i class="bi {{ $ikon }}"></i></span>
                    <h2 class="h6 fw-bold mt-3">{{ $judul }}</h2>
                    <p class="small redup mb-0">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section id="cara" class="container py-5">
        <h2 class="h3 fw-bold text-center mb-4">Mulai dalam tiga langkah</h2>
        <div class="row g-3">
            @foreach ([
                ['Buat akun', 'Daftar dengan nama, email, dan kata sandi.'],
                ['Catat aktivitas', 'Masukkan latihan dan pengukuran tubuhmu.'],
                ['Pantau perkembangan', 'Lihat grafik, target, dan streak.'],
            ] as $i => [$judul, $isi])
                <div class="col-md-4">
                    <div class="lp-kotak p-4 h-100">
                        <div class="display-6 fw-bold lime">{{ $i + 1 }}</div>
                        <h3 class="h5">{{ $judul }}</h3>
                        <p class="redup mb-0">{{ $isi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="tentang" class="container py-5 text-center">
        <h2 class="h3 fw-bold">Tentang FitTrack</h2>
        <p class="redup mx-auto" style="max-width: 36rem">Proyek UAS Pengembangan Aplikasi Web, Telkom University Surabaya, yang mendukung SDG 3: kehidupan sehat dan sejahtera.</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-lime btn-lg px-4">{{ auth()->check() ? 'Buka dashboard' : 'Daftar gratis' }}</a>
    </section>
</main>

<footer class="text-center redup small py-4 border-top border-secondary-subtle">FitTrack. Catat, pantau, berkembang.</footer>
</body>
</html>