<!DOCTYPE html>
<html lang="id" data-bs-theme="{{ auth()->user()->tema ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FitTrack') - FitTrack</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-md border-bottom mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">FitTrack</a>
            @auth
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        <span>{{ auth()->user()->nama }}</span>
                        <form method="POST" action="{{ route('tema') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">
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

    <main class="container">
        @yield('content')
    </main>

    @sweetAlert
</body>
</html>
