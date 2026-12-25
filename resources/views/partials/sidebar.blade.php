@auth
<header class="fit-top sticky-top d-flex align-items-center gap-2 px-3 mb-4">
    <button class="btn btn-sm btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu"><i class="bi bi-list"></i></button>
    <a href="{{ route('dashboard') }}" class="fw-bold text-body text-decoration-none me-auto" title="Ke dashboard">@yield('title', 'FitTrack')</a>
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
    {{-- Tombol halaman yang sedang dibuka diberi warna --}}
    <a href="{{ route('login') }}" @class(['btn btn-sm me-2', 'btn-primary' => request()->routeIs('login'), 'btn-outline-secondary' => ! request()->routeIs('login')]) @if (request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
    <a href="{{ route('register') }}" @class(['btn btn-sm', 'btn-primary' => ! request()->routeIs('login'), 'btn-outline-secondary' => request()->routeIs('login')]) @if (request()->routeIs('register')) aria-current="page" @endif>Daftar</a>
</header>
@endauth
